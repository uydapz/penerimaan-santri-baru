<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\{Registration, User, Payment};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('components.pages.Daftar', [
            'title' => 'Daftar',
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'nik' => 'required|string|unique:registrations,nik',
            'nisn' => 'nullable|string|unique:registrations,nisn',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jalan_dusun' => 'required|string|max:255',
            'desa_kelurahan' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten_kota' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'kode_pos' => 'required|string',
            'tempat_tinggal' => 'required|string',
            'deskripsi_tempat_tinggal' => 'nullable|string',
            'penyakit' => 'nullable|string',
            'penanganan_khusus' => 'nullable|string',
            'deskripsi_penanganan' => 'nullable|string',
            'jenjang_pendidikan' => 'required|string',
            'riwayat_pendidikan_formal' => 'required|string',
            'riwayat_pesantren' => 'nullable|string',
            'ukuran_baju' => 'required|string',
            'ukuran_songkok' => 'required|string',
            'nama_ayah' => 'required|string|max:255',
            'nik_ayah' => 'nullable|string',
            'pekerjaan_ayah' => 'required|string|max:255',
            'penghasilan_ayah' => 'required|string',
            'nama_ibu' => 'required|string|max:255',
            'nik_ibu' => 'nullable|string',
            'pekerjaan_ibu' => 'required|string|max:255',
            'penghasilan_ibu' => 'required|string',
            'nomor_telepon' => 'required|string',
            'fileKTP' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'fileKK' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'fileAkta' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'fileIjazah' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'fileSK' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            //users table
            'name' => 'required|unique:users,name|string',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'file' => ':attribute harus berupa file.',
            'mimes' => ':attribute harus berformat: :values.',
            'max' => ':attribute tidak boleh lebih dari :max KB.',
            'password.min' => ':attribute minimal 6 karakter.',
            'unique' => ':attribute sudah ada sebelumnya.',
            'nik.unique' => ':attribute santri sudah ada sebelumnya.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Start a transaction
        DB::beginTransaction();

        try {
            // Create User
            $user = new User();
            $user->email = $request->email;
            $user->role = 0;
            $user->password = Hash::make($request->password);
            $user->name = $request->name;
            $user->save();

            // Create Registration
            $registration = new Registration();
            // Generate Registration Number
            $date = now()->format('Ymd');
            $id = str_pad($user->id, 4, '0', STR_PAD_LEFT);
            $registration->regist_number = "PSB{$date}-{$id}";

            $registration->user_id = $user->id;
            $registration->fill($request->except(['fileKTP', 'fileIjazah', 'fileKK', 'fileAkta', 'fileSK']));

            foreach (['fileKTP', 'fileIjazah', 'fileKK', 'fileAkta', 'fileSK'] as $file) {
                if ($request->hasFile($file)) {
                    $path = $request->file($file)->store('berkas');
                    $registration->$file = $path;

                    session([$file => $path]);
                } else {
                    if (session()->has($file)) {
                        $registration->$file = session($file);
                    }
                }
            }
            $registration->save();

            // Create Payment
            $payment = new Payment();
            $payment->registrations_id = $registration->id;
            $payment->status_payment = 0;
            $payment->save();

            // If everything is successful, commit the transaction
            DB::commit();

            // Redirect to success page
            return redirect()->back()->with('success', 'Pendaftaran berhasil, silahkan menuju laman login untuk melanjutkan pembayaran [Menu ➡️ Lainnya ➡️ Login]');
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            DB::rollBack();

            // Handle error, log exception or return error response
            return redirect()->back()->withErrors(['message' => 'Terjadi kesalahan, silakan coba lagi.']);
        }
    }

    public function destroy($id)
    {
        $registration = Registration::find($id);

        if (!$registration) {
            return redirect('/daftar')->withErrors(['message' => 'Data tidak ditemukan.']);
        }

        $files = ['fileKTP', 'fileKK', 'fileIjazah', 'fileAkta', 'fileSK'];
        foreach ($files as $file) {
            if ($registration->$file && Storage::exists($registration->$file)) {
                Storage::delete($registration->$file);
            }
        }

        $user = $registration->user;
        $registration->delete();

        if ($user) {
            $user->delete();
        }

        return redirect('/daftar')->with('success', 'Datamu berhasil dihapus😊🙏.');
    }
}
