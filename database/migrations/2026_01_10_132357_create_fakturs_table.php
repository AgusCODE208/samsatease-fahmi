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
        Schema::create('fakturs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dealer_id')->constrained('dealers')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('types')->onDelete('cascade');
            $table->foreignId('wilayah_id')->constrained('wilayahs')->onDelete('cascade');
            $table->foreignId('wilayah_beranak_id')->nullable()->constrained('wilayah_beranaks')->nullOnDelete();
            $table->foreignId('rekap_keuangan_id')
                ->nullable()
                ->constrained('rekap_keuangans')
                ->nullOnDelete();

            $table->string('nama_pemilik');
            $table->string('no_mesin')->unique();
            $table->decimal('pajak', 12, 2)->default(0);
            $table->decimal('adm2', 12, 2)->default(0); //biaya adm global
            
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
        Schema::dropIfExists('fakturs');
    }
};
