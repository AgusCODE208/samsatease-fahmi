# Panduan Deploy Laravel ke AWS dengan Docker (Free Tier)

## 📋 Persiapan

### 1. Setup AWS Account
- Daftar di [AWS Free Tier](https://aws.amazon.com/free)
- Verifikasi kartu kredit (tidak akan dicharge dalam limit free tier)
- Login ke AWS Console

### 2. Install Tools Lokal
```bash
# Install Docker Desktop
# Download: https://www.docker.com/products/docker-desktop

# Verifikasi instalasi
docker --version
docker-compose --version
```

---

## 🐳 Test Docker Lokal

### 1. Setup Environment
```bash
cd d:\SamsatEase\backend

# Copy .env
copy .env.example .env

# Edit .env untuk Docker
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=samsatease
DB_USERNAME=root
DB_PASSWORD=secret123
```

### 2. Build & Run
```bash
# Build image
docker-compose build

# Start containers
docker-compose up -d

# Check status
docker-compose ps

# Run migrations
docker-compose exec app php artisan migrate --seed

# Generate key
docker-compose exec app php artisan key:generate
```

### 3. Test Aplikasi
- Buka browser: http://localhost:8000
- Jika berhasil, lanjut deploy ke AWS

---

## ☁️ Deploy ke AWS ECS (Free Tier)

### Opsi 1: AWS ECS Fargate (Recommended)

#### A. Setup IAM User
1. AWS Console → IAM → Users → Create User
2. Username: `github-deployer`
3. Attach policies:
   - `AmazonECS_FullAccess`
   - `AmazonEC2ContainerRegistryFullAccess`
   - `IAMFullAccess`
4. Create Access Key → Simpan:
   - `AWS_ACCESS_KEY_ID`
   - `AWS_SECRET_ACCESS_KEY`

#### B. Setup ECR (Container Registry)
```bash
# Login AWS CLI
aws configure
# Masukkan Access Key ID & Secret

# Create ECR repository
aws ecr create-repository \
    --repository-name samsatease \
    --region ap-southeast-1

# Output: Simpan repositoryUri
# Contoh: 123456789.dkr.ecr.ap-southeast-1.amazonaws.com/samsatease
```

#### C. Setup RDS MySQL (Free Tier)
1. AWS Console → RDS → Create Database
2. Pilih:
   - Engine: MySQL 8.0
   - Template: **Free tier**
   - DB instance: **db.t3.micro** (750 jam/bulan gratis)
   - Storage: 20 GB (gratis)
   - Username: `admin`
   - Password: `<password-anda>`
   - Public access: **Yes** (untuk testing)
3. Security Group: Allow port 3306 dari ECS
4. Simpan endpoint: `xxx.rds.amazonaws.com`

#### D. Setup ECS Cluster
```bash
# Create cluster
aws ecs create-cluster \
    --cluster-name samsatease-cluster \
    --region ap-southeast-1
```

#### E. Create Task Definition
Buat file `task-definition.json`:
```json
{
  "family": "samsatease-task",
  "networkMode": "awsvpc",
  "requiresCompatibilities": ["FARGATE"],
  "cpu": "256",
  "memory": "512",
  "containerDefinitions": [
    {
      "name": "samsatease-app",
      "image": "123456789.dkr.ecr.ap-southeast-1.amazonaws.com/samsatease:latest",
      "portMappings": [
        {
          "containerPort": 80,
          "protocol": "tcp"
        }
      ],
      "environment": [
        {"name": "APP_ENV", "value": "production"},
        {"name": "APP_DEBUG", "value": "false"},
        {"name": "DB_CONNECTION", "value": "mysql"},
        {"name": "DB_HOST", "value": "xxx.rds.amazonaws.com"},
        {"name": "DB_PORT", "value": "3306"},
        {"name": "DB_DATABASE", "value": "samsatease"},
        {"name": "DB_USERNAME", "value": "admin"},
        {"name": "DB_PASSWORD", "value": "your-password"}
      ],
      "logConfiguration": {
        "logDriver": "awslogs",
        "options": {
          "awslogs-group": "/ecs/samsatease",
          "awslogs-region": "ap-southeast-1",
          "awslogs-stream-prefix": "ecs"
        }
      }
    }
  ]
}
```

Register task:
```bash
aws ecs register-task-definition \
    --cli-input-json file://task-definition.json
```

#### F. Create ECS Service
```bash
# Create service
aws ecs create-service \
    --cluster samsatease-cluster \
    --service-name samsatease-service \
    --task-definition samsatease-task \
    --desired-count 1 \
    --launch-type FARGATE \
    --network-configuration "awsvpcConfiguration={subnets=[subnet-xxx],securityGroups=[sg-xxx],assignPublicIp=ENABLED}"
```

#### G. Setup GitHub Secrets
1. GitHub repo → Settings → Secrets and variables → Actions
2. Tambahkan:
   - `AWS_ACCESS_KEY_ID`: dari IAM user
   - `AWS_SECRET_ACCESS_KEY`: dari IAM user

#### H. Deploy
```bash
# Push ke GitHub
git add .
git commit -m "Add Docker deployment"
git push origin main

# GitHub Actions akan otomatis:
# 1. Build Docker image
# 2. Push ke ECR
# 3. Deploy ke ECS
```

---

### Opsi 2: AWS Lightsail Container (Lebih Mudah)

#### A. Setup via Console
1. AWS Console → Lightsail → Containers → Create container service
2. Pilih:
   - Location: Singapore (ap-southeast-1)
   - Power: **Nano** ($7/bulan, 3 bulan gratis)
   - Scale: 1 node
3. Setup deployment:
   - Container name: `samsatease`
   - Image: Upload dari lokal atau ECR
   - Port: 80
   - Environment variables: (sama seperti di atas)

#### B. Deploy Manual
```bash
# Build image
docker build -t samsatease .

# Push ke Lightsail
aws lightsail push-container-image \
    --service-name samsatease-service \
    --label samsatease \
    --image samsatease

# Deploy
aws lightsail create-container-service-deployment \
    --service-name samsatease-service \
    --containers file://containers.json \
    --public-endpoint file://public-endpoint.json
```

---

## 💰 Estimasi Biaya Free Tier

### ECS Fargate
- **Fargate**: 20 GB storage gratis/bulan (permanent)
- **ECR**: 500 MB storage gratis/bulan (permanent)
- **RDS t3.micro**: 750 jam/bulan (12 bulan pertama)
- **Data Transfer**: 15 GB/bulan (permanent)

**Total: $0/bulan untuk 12 bulan pertama**
Setelah 12 bulan: ~$15-20/bulan

### Lightsail Container
- **Nano**: $7/bulan (3 bulan gratis untuk akun baru)
- Sudah include: compute, storage, data transfer

**Total: $0 untuk 3 bulan, lalu $7/bulan**

---

## 🔧 Troubleshooting

### Container tidak start
```bash
# Check logs
docker-compose logs app

# Masuk ke container
docker-compose exec app bash

# Check permissions
ls -la storage/
```

### Database connection error
```bash
# Test koneksi dari container
docker-compose exec app php artisan tinker
>>> DB::connection()->getPdo();
```

### AWS deployment gagal
```bash
# Check ECS logs
aws logs tail /ecs/samsatease --follow

# Check task status
aws ecs describe-tasks \
    --cluster samsatease-cluster \
    --tasks <task-id>
```

---

## 📝 Maintenance

### Update aplikasi
```bash
# Push changes
git add .
git commit -m "Update feature"
git push origin main

# GitHub Actions akan auto-deploy
```

### Rollback
```bash
# List images
aws ecr list-images --repository-name samsatease

# Update service ke image lama
aws ecs update-service \
    --cluster samsatease-cluster \
    --service samsatease-service \
    --task-definition samsatease-task:1
```

### Backup database
```bash
# Export dari RDS
aws rds create-db-snapshot \
    --db-instance-identifier samsatease-db \
    --db-snapshot-identifier samsatease-backup-$(date +%Y%m%d)
```

---

## 🎯 Checklist Deployment

- [ ] Docker berjalan lokal (http://localhost:8000)
- [ ] AWS Account sudah dibuat
- [ ] IAM User dengan permissions sudah dibuat
- [ ] ECR repository sudah dibuat
- [ ] RDS MySQL sudah running
- [ ] ECS Cluster sudah dibuat
- [ ] Task Definition sudah registered
- [ ] ECS Service sudah running
- [ ] GitHub Secrets sudah ditambahkan
- [ ] Push ke GitHub dan cek Actions
- [ ] Aplikasi bisa diakses via public IP/domain

---

## 🔗 Resources

- [AWS Free Tier](https://aws.amazon.com/free)
- [ECS Documentation](https://docs.aws.amazon.com/ecs)
- [Docker Documentation](https://docs.docker.com)
- [Laravel Deployment](https://laravel.com/docs/deployment)
