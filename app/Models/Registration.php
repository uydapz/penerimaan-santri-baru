<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $table = 'registrations';

    protected $fillable = [
        'regist_number',
        'nama_lengkap',
        'jenis_kelamin',
        'nik',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jalan_dusun',
        'desa_kelurahan',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'kode_pos',
        'tempat_tinggal',
        'deskripsi_tempat_tinggal',
        'penyakit',
        'penanganan_khusus',
        'deskripsi_penanganan',
        'jenjang_pendidikan',
        'riwayat_pendidikan_formal',
        'riwayat_pesantren',
        'ukuran_baju',
        'ukuran_songkok',
        'nama_ayah',
        'nik_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'nama_ibu',
        'nik_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',
        'nomor_telepon',
        'fileKTP',
        'fileKK',
        'fileAkta',
        'fileIjazah',
        'fileSK',
        'form_generated',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pay()
    {
        return $this->hasOne(Payment::class, 'registrations_id');
    }
}
