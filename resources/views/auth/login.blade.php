<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SamsatEase</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icons/bootstrap-icons.css') }}">

    <style>
        /* Hide browser autofill icons */
        input::-ms-reveal,
        input::-ms-clear { display: none; }
        input::-webkit-contacts-auto-fill-button,
        input::-webkit-credentials-auto-fill-button {
            display: none !important;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn { animation: fadeIn 0.8s ease-in-out; }

        /* Background gradient */
        .samsat-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 25%, #2563eb 50%, #3b82f6 75%, #60a5fa 100%);
            min-height: 100vh;
            padding: 20px;
        }

        /* Card design - DIKECILKAN */
        .card-shadow {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            border: none;
        }

        /* Button hover effect */
        .btn-hover {
            transition: all 0.3s ease;
        }
        .btn-hover:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 15px rgba(37, 99, 235, 0.2);
        }

        /* Form control styling */
        .form-control-custom {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .form-control-custom:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        /* Icon styling - DIKECILKAN */
        .input-icon-left {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 0.9rem; /* DIKECILKAN */
            pointer-events: none;
            z-index: 2;
        }

        /* Eye icon styling - DIPERBAIKI */
        .input-icon-right {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0;
            color: #6c757d;
            cursor: pointer;
            font-size: 0.9rem; /* DIKECILKAN */
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .input-icon-right:hover {
            color: #0d6efd;
        }

        /* Input padding untuk ikon */
        .input-icon-input {
            padding-left: 38px; /* DIKECILKAN */
            padding-right: 38px; /* DIKECILKAN */
        }

        /* Checkbox styling */
        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }
        .form-check-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .samsat-gradient {
                padding: 15px;
            }
        }

        @media (max-width: 576px) {
            .samsat-gradient {
                padding: 10px;
            }
            .logo-container {
                width: 55px !important;
                height: 55px !important;
            }
            .logo-icon {
                font-size: 1.4rem !important;
            }
        }

        @media (max-width: 400px) {
            .samsat-gradient {
                padding: 8px;
            }
            .form-control-custom {
                font-size: 14px;
            }
        }

        /* Eye icon animation */
        @keyframes eyeBlink {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .eye-blink {
            animation: eyeBlink 0.3s ease;
        }
    </style>
</head>
<body class="samsat-gradient d-flex align-items-center justify-content-center p-2 p-md-3">

    <div class="w-100" style="max-width: 380px"> <!-- DIKECILKAN dari 420px -->
        <div class="bg-white card-shadow rounded-3 p-4 animate-fadeIn login-card">
            <!-- Logo -->
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 mb-3 logo-container" style="width: 60px; height: 60px;"> <!-- DIKECILKAN -->
                    <i class="bi bi-car-front-fill logo-icon" style="font-size: 1.6rem; color: #2563eb;"></i> <!-- DIKECILKAN -->
                </div>
                <h2 class="h4 fw-bold text-dark mb-1">SamsatEase</h2> <!-- DIKECILKAN -->
                <p class="text-muted small mb-2">Sistem Pengelolaan Data Samsat</p>
                <div class="mx-auto" style="width: 50px; height: 2px; background-color: #2563eb; border-radius: 1px;"></div> <!-- DIKECILKAN -->
            </div>

            <!-- Error & Success Alerts -->
            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-3 p-2 small" role="alert"> <!-- DIKECILKAN -->
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <div class="small">{{ session('error') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center mb-3 p-2 small" role="alert"> <!-- DIKECILKAN -->
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div class="small">{{ session('success') }}</div>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start mb-3 p-2 small" role="alert"> <!-- DIKECILKAN -->
                    <i class="bi bi-exclamation-circle-fill me-2 mt-1"></i>
                    <div class="small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('postlogin') }}" class="needs-validation" novalidate>
                @csrf

                <!-- Username -->
                <div class="mb-3">
                    <label for="username" class="form-label fw-medium mb-2 small">Username</label>
                    <div class="position-relative">
                        <i class="bi bi-person input-icon-left"></i>
                        <input type="text"
                            name="username"
                            id="username"
                            class="form-control form-control-custom input-icon-input py-2"
                            placeholder="Masukkan username"
                            required>
                        <div class="invalid-feedback small">
                            Harap masukkan username
                        </div>
                    </div>
                </div>

                <!-- Password - DIPERBAIKI -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-medium mb-2 small">Password</label>
                    <div class="position-relative">
                        <i class="bi bi-lock input-icon-left"></i>
                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control form-control-custom input-icon-input py-2"
                            placeholder="Masukkan password"
                            required>

                        <!-- Eye icon button - DIPERBAIKI -->
                        <button type="button"
                                id="togglePassword"
                                class="input-icon-right"
                                aria-label="Toggle password visibility">
                            <i id="eyeIcon" class="bi bi-eye"></i>
                        </button>

                        <div class="invalid-feedback small">
                            Harap masukkan password
                        </div>
                    </div>
                </div>

                <!-- Remember me option -->
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="remember_me"
                               id="remember_me">
                        <label class="form-check-label ms-2 small" for="remember_me">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <!-- Button -->
                <div class="d-grid mb-3">
                    <button type="submit"
                            class="btn btn-primary btn-hover fw-medium py-2"> 
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk ke Sistem
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="mt-3 pt-3 border-top">
                <p class="text-center text-muted small mb-0">
                    © {{ date('Y') }} SamsatEase
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        // Toggle show password - DIPERBAIKI
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            // Toggle password visibility
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            // Toggle eye icon with animation
            eyeIcon.classList.remove('bi-eye', 'bi-eye-slash');
            if (isPassword) {
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                eyeIcon.classList.add('bi-eye');
            }

            // Add animation
            eyeIcon.classList.add('eye-blink');
            setTimeout(() => {
                eyeIcon.classList.remove('eye-blink');
            }, 300);
        });

        // Form validation
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })();

        // Auto focus on username field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('username').focus();
        });
    </script>
</body>
</html>
