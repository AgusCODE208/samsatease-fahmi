<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rekap_keuangans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();

            $table->decimal('total_faktur', 12, 2)->default(0);
            $table->decimal('total_stck', 12, 2)->default(0);

            $table->decimal('mutasi', 12, 2)->nullable();
            // (+) nambah, (-) kurang, boleh null

            $table->decimal('transfer', 12, 2)->default(0);
            $table->decimal('sisa_lama', 12, 2)->default(0);
            $table->decimal('sisa_uang', 12, 2)->default(0);
            $table->decimal('sisa_kurang', 12, 2)->default(0);
            $table->timestamp('exported_at')->nullable();
            $table->timestamp('printed_at')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_keuangans');
    }
};
