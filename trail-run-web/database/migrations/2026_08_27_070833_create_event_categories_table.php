<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('nama_kategori');
            $table->string('jarak')->nullable();
            $table->decimal('harga', 15, 2)->default(0);
            $table->decimal('harga_wna', 15, 2)->nullable();
            $table->integer('kuota');
            $table->integer('kuota_tersedia');
            $table->string('start_time')->default('06:00');
            $table->string('elevation_gain')->default('200 M');
            $table->string('cut_off_time')->default('4 Hours');
            $table->text('qualifications')->nullable();
            $table->text('race_inclusions')->nullable();
            $table->string('jersey_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_categories');
    }
};
