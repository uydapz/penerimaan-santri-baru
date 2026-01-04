<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class SantriExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return User::with('fams')
            ->get()
            ->filter(fn($user) => optional($user->fams)->regist_number); // Hanya user yang punya registrasi
    }

    public function headings(): array
    {
        return [
            'Nomor Registrasi',
            'Nama Lengkap',
            'Jenis Kelamin',
            'NIK',
            'NISN',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Nomor Telepon',
            'Alamat',
            'Tempat Tinggal',
            'Tempat Tinggal Lainnya',
            'Penyakit',
            'Penanganan Khusus',
            'Pendidikan Yang Dipilih',
            'Riwayat Pendidikan Formal',
            'Riwayat Pesantren',
            'Ukuran Baju',
            'Ukuran Songkok',
            'Nama Ayah',
            'NIK Ayah',
            'Pekerjaan Ayah',
            'Penghasilan Ayah',
            'Nama Ibu',
            'NIK Ibu',
            'Pekerjaan Ibu',
            'Penghasilan Ibu',
            'Email'
        ];
    }

    public function map($user): array
    {
        $fams = optional($user->fams);

        return [
            $fams->regist_number ?? '-',
            $fams->nama_lengkap ?? '-',
            $fams->jenis_kelamin ?? '-',
            $fams->nik ?? '-',
            $fams->nisn ?? '-',
            $fams->tempat_lahir ?? '-',
            $fams->tanggal_lahir ? Carbon::parse($fams->tanggal_lahir)->format('d-m-Y') : '-',
            $fams->nomor_telepon ? preg_replace('/^0/', '62', $fams->nomor_telepon) : '-',
            "{$fams->jalan_dusun}, {$fams->desa_kelurahan}, {$fams->kecamatan}, {$fams->kabupaten_kota}, {$fams->provinsi}, {$fams->kode_pos}",
            $fams->tempat_tinggal ?? '-',
            $fams->deskripsi_tempat_tinggal ?? '-',
            $fams->penyakit ?? '-',
            $fams->penanganan_khusus == 'Iya' ? $fams->deskripsi_penanganan : '-',
            $fams->jenjang_pendidikan ?? '-',
            $fams->riwayat_pendidikan_formal ?? '-',
            $fams->riwayat_pesantren ?? '-',
            $fams->ukuran_baju ?? '-',
            $fams->ukuran_songkok ?? '-',
            $fams->nama_ayah ?? '-',
            $fams->nik_ayah ?? '-',
            $fams->pekerjaan_ayah ?? '-',
            $fams->penghasilan_ayah ?? '-',
            $fams->nama_ibu ?? '-',
            $fams->nik_ibu ?? '-',
            $fams->pekerjaan_ibu ?? '-',
            $fams->penghasilan_ibu ?? '-',
            $user->email ?? '-',
        ];
    }
}
