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
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('jenis_buah_id')->constrained('jenis_buahs')->cascadeOnDelete();
            $table->string('gambar')->nullable();
            $table->unsignedTinyInteger('warna_r')->default(0);
            $table->unsignedTinyInteger('warna_g')->default(0);
            $table->unsignedTinyInteger('warna_b')->default(0);
            $table->float('panjang')->nullable()->comment('cm');
            $table->float('diameter')->nullable()->comment('cm');
            $table->float('area')->nullable()->comment('pixel');
            $table->unsignedTinyInteger('tingkat_kematangan')->default(1)->comment('1=mentah, 2=setengah matang, 3=matang');
            $table->enum('tekstur', ['baik', 'buruk'])->default('baik');
            $table->boolean('hasil_deteksi')->default(false)->comment('0=tidak layak, 1=layak');
            $table->float('skor_kualitas')->default(0)->comment('skor 0-100');
            $table->float('akurasi_model')->default(0)->comment('persentase akurasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
