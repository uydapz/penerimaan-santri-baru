<?php

namespace App\Http\Controllers;

use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function generateDocx()
    {
        // **1. Ambil template DOCX**
        $templatePath = storage_path('app/form_template/formulir_santri.docx');
        if (!file_exists($templatePath)) {
            return response()->json(['error' => 'Template tidak ditemukan!'], 404);
        }

        $template = new TemplateProcessor($templatePath);

        // **2. Ambil data dari database**
        $user = Auth::user();
        $fams = $user->fams;

        // **3. Ganti placeholder dalam DOCX**
        // up
        $template->setValue('no_registrasi', $fams->regist_number ?? '');

        // pribadi
        $template->setValue('nama_lengkap', $fams->nama_lengkap ?? '');
        $template->setValue('jenis_kelamin', $fams->jenis_kelamin ?? '');
        $template->setValue('nik', $fams->nik ?? '');
        $template->setValue('nisn', $fams->nisn ?? '');
        $template->setValue('tempat_lahir', $fams->tempat_lahir ?? '');
        $template->setValue('tanggal_lahir', $fams->tanggal_lahir ?? '');

        // tempat tinggal
        $template->setValue('jalan', $fams->jalan_dusun ?? '');
        $template->setValue('desa', $fams->desa_kelurahan ?? '');
        $template->setValue('kecamatan', $fams->kecamatan ?? '');
        $template->setValue('kota', $fams->kabupaten_kota ?? '');
        $template->setValue('provinsi', $fams->provinsi ?? '');
        $template->setValue('kode_pos', $fams->kode_pos ?? '');
        if ($fams->deskripsi_tempat_tinggal != 'Lainnya') {
            $template->setValue('tempat_tinggal', $fams->tempat_tinggal ?? '');
        } else {
            $template->setValue('tempat_tinggal', $fams->deskripsi_tempat_tinggal ?? '');
        }

        // penyakit
        $template->setValue('penyakit', $fams->penyakit ?? '');
        if ($fams->penanganan_khusus == 1) {
            $template->setValue('penanganan', $fams->deskripsi_penanganan ?? '');
        } else {
            $template->setValue('penanganan', 'Tidak ada penanganan khusus');
        }

        // pendidikan
        $template->setValue('pendidikan_dipilih', $fams->jenjang_pendidikan ?? '');
        $template->setValue('riwayat_formal', $fams->riwayat_pendidikan_formal ?? '');
        $template->setValue('riwayat_pesantren', $fams->riwayat_pesantren ?? '');

        // seragam
        $template->setValue('ukuran_baju', $fams->ukuran_baju ?? '');
        $template->setValue('ukuran_songkok', $fams->ukuran_songkok ?? '');

        // orangtua
        $template->setValue('nama_ayah', $fams->nama_ayah ?? '');
        $template->setValue('nik_ayah', $fams->nik_ayah ?? '');
        $template->setValue('pekerjaan_ayah', $fams->pekerjaan_ayah ?? '');
        $template->setValue('gaji_ayah', $fams->penghasilan_ayah ?? '');
        $template->setValue('nama_ibu', $fams->nama_ibu ?? '');
        $template->setValue('nik_ibu', $fams->nik_ibu ?? '');
        $template->setValue('pekerjaan_ibu', $fams->pekerjaan_ibu ?? '');
        $template->setValue('gaji_ibu', $fams->penghasilan_ibu ?? '');
        $template->setValue('no_telepon', $fams->nomor_telepon ?? '');


        // **4. Pastikan Folder Penyimpanan Ada**
        Storage::makeDirectory('formulir_santri'); // Simpan di storage/app/formulir_santri/

        // **5. Tentukan Path Penyimpanan**
        $filename = 'Formulir_Santri_' . ($fams->regist_number ?? 'Unknown') . '.docx';
        $savePath = storage_path("app/formulir_santri/$filename"); // Sesuai lokasi di storage/app/

        // **6. Simpan File ke Storage**
        $template->saveAs($savePath);

        // **8. Kembalikan Link Download**
        $fams->form_generated = 1;
        $fams->save();

        // **9. Kembalikan Link Download**
        return redirect()->back()->with('success', 'Formulir dihasilkan');
    }

    public function downloadDocx($filename)
    {
        // **1. Tentukan lokasi file dalam storage**
        $path = storage_path("app/formulir_santri/$filename");

        // **2. Cek apakah file ada**
        if (!file_exists($path)) {
            return abort(404, 'Formulir tidak ada!');
        }

        // **3. Download file**
        return response()->download($path);
    }
}
