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
        Schema::create('stnks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktur_id')->constrained('fakturs')->onDelete('cascade');
            $table->foreignId('proses_id')->constrained('proses')->onDelete('cascade');

            $table->string('no_polisi')->unique();

            $table->decimal('pajak', 12, 2);
            $table->integer('tahun')->nullable();
            $table->integer('tahun_acc')->nullable();

            $table->integer('progresif_ke')->default(1);
            $table->decimal('progresif_nominal', 12, 2)->default(0);

            $table->decimal('total', 12, 2);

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
        Schema::dropIfExists('stnks');
    }
};
