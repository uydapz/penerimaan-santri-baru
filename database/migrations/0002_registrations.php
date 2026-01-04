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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('regist_number');
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin');
            $table->string('nik');
            $table->string('nisn')->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jalan_dusun');
            $table->string('desa_kelurahan');
            $table->string('kecamatan');
            $table->string('kabupaten_kota');
            $table->string('provinsi');
            $table->string('kode_pos');
            $table->string('tempat_tinggal');
            $table->string('deskripsi_tempat_tinggal')->nullable();
            $table->string('penyakit')->nullable();
            $table->boolean('penanganan_khusus')->nullable();
            $table->string('deskripsi_penanganan')->nullable();
            $table->string('jenjang_pendidikan');
            $table->string('riwayat_pendidikan_formal');
            $table->string('riwayat_pesantren')->nullable();
            $table->string('ukuran_baju');
            $table->string('ukuran_songkok');
            $table->string('nama_ayah');
            $table->string('nik_ayah')->nullable();
            $table->string('pekerjaan_ayah');
            $table->string('penghasilan_ayah');
            $table->string('nama_ibu');
            $table->string('nik_ibu')->nullable();
            $table->string('pekerjaan_ibu');
            $table->string('penghasilan_ibu');
            $table->string('nomor_telepon');
            $table->string('fileKTP');
            $table->string('fileKK');
            $table->string('fileAkta');
            $table->string('fileIjazah')->nullable();
            $table->string('fileSK')->nullable();
            $table->boolean('form_generated')->default(false);
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
