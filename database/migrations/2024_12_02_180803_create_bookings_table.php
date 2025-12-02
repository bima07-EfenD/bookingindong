<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('facility_id')->constrained('facilities')->onDelete('cascade');
            $table->date('tanggal_booking');
            $table->decimal('harga_per_hari', 10, 2)->default(0);
            $table->decimal('total_harga', 10, 2);
            $table->enum('tipe_penyewa', ['EO', 'Komunitas', 'UMKM', 'Masyarakat Umum'])->nullable();
            $table->enum('status', ['pending', 'approved', 'cancelled', 'completed'])->default('pending');
            $table->text('catatan')->nullable();
            $table->string('approval_note')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
