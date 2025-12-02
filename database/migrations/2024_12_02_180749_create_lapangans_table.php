<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Buat tabel kategori fasilitas publik
        Schema::create('facility_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        // 2. Buat tabel facilities langsung (bukan rename)
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('facility_categories')->onDelete('set null');
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('alamat')->nullable();
            $table->integer('kapasitas')->nullable();
            $table->decimal('harga_per_hari', 10, 2)->default(0);
            $table->string('lokasi_gps')->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('facility_categories');
    }
};
