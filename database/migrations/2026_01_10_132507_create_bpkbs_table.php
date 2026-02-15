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
        Schema::create('bpkbs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktur_id')->constrained()->onDelete('cascade');
            $table->foreignId('stnk_id')->constrained()->onDelete('cascade');

            $table->string('no_bpkb')->unique();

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
        Schema::dropIfExists('bpkbs');
    }
};
