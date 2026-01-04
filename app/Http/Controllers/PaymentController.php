<?php

namespace App\Http\Controllers;

use App\Models\{Registration, Payment, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{

    public function index()
    {
        $reg = Registration::with('user', 'pay')->paginate(20);
        return view('components.pages.Payment', [
            'title' => 'Pembayaran',
            'reg' => $reg
        ]);
    }

    public function upbukti(Request $request, $id)
    {
        // Cari data registrasi berdasarkan user
        $payment = Payment::where('id', $id)->first();

        if (!$payment) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $request->validate([
            'bukti_tf' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'bukti_tf.required' => 'Bukti transfer harus diupload.',
            'bukti_tf.image' => 'File yang diupload harus berupa gambar.',
            'bukti_tf.mimes' => 'Format gambar yang diperbolehkan: jpeg, png, jpg.',
            'bukti_tf.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Upload file jika ada
        if ($request->hasFile('bukti_tf')) {
            $path = $request->file('bukti_tf')->store('bukti_pembayaran');

            // Hapus bukti sebelumnya jika ada
            if ($payment->bukti_tf) {
                Storage::delete($payment->bukti_tf);
            }

            // Update bukti pembayaran
            $payment->update([
                'bukti_tf' => $path,
                'status_payment' => 0,
            ]);
        }
        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $payment = Payment::where('registrations_id', $id)->first();
    
        if ($payment && $payment->bukti_tf) {
            Storage::delete($payment->bukti_tf);
    
            $payment->update([
                'bukti_tf' => null,
                'status_payment' => 0,
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'Bukti transfer berhasil dihapus.',
                'status_payment' => 0
            ]);
        }
    
        return response()->json([
            'success' => false,
            'message' => 'Bukti transfer tidak ditemukan.'
        ], 404);
    }


    public function update(Request $request)
    {
        $request->validate([
            'registrations_id' => 'required|exists:registrations,id',
            'keterangan' => 'nullable|string',
            'konfirmasi' => 'nullable|boolean',
        ]);

        $payment = Payment::where('registrations_id', $request->registrations_id)->first();

        if ($payment) {
            // Hanya update nilai yang ada di request, tanpa menghapus yang tidak dikirim
            $payment->update([
                'keterangan' => $request->filled('keterangan') ? $request->keterangan : null,
                'status_payment' => $request->konfirmasi ?? $payment->status_payment,
            ]);
        } else {
            Payment::create([
                'registrations_id' => $request->registrations_id,
                'keterangan' => $request->filled('keterangan') ? $request->keterangan : null,
                'status_payment' => $request->konfirmasi ?? 0,
            ]);
        }

        return response()->json(['success' => 'Data berhasil diperbarui']);
    }
}
