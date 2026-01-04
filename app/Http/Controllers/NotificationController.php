<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications; // Mengambil notifikasi pengguna
        $reg = Registration::all();
        return view('components.pages.Notifikasi', [
            'title' => 'Notifikasi',
            'reg' => $reg
        ], compact('notifications'));
    }

    public function destroy($id)
    {
        // Menggunakan method `find` untuk mencari notifikasi berdasarkan ID
        $notification = Auth::user()->notifications()->find($id);

        if ($notification) {
            $notification->delete();
            return redirect()->back()->with('success', 'Notifikasi dihapus');
        }

        return redirect()->back()->with('error', 'Notifikasi tidak ditemukan');
    }

    public function destroyAll()
    {
        Auth::user()->notifications()->delete(); // Menghapus semua notifikasi dengan benar
        return redirect()->back()->with('success', 'Semua notifikasi dihapus');
    }

    public function sendNotification(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'senderName' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:255',
            'users' => 'nullable|array',  // Optional, untuk pengguna yang dipilih
            'users.*' => 'exists:users,id',  // Validasi user ID
            'sendAllUsers' => 'nullable|boolean',
        ]);

        // Mengirim notifikasi ke semua pengguna jika opsi diklik
        if ($request->has('sendAllUsers') && $request->sendAllUsers == true) {
            $users = User::all();  // Ambil semua pengguna
        } elseif ($request->has('users') && count($validated['users']) > 0) {
            // Jika ada pengguna yang dipilih
            $users = User::whereIn('id', $validated['users'])->get();
        } else {
            // Jika tidak ada pengguna yang dipilih dan tidak ada opsi "sendAllUsers" yang dicentang
            return back()->with('error', 'Pilih pengguna atau centang kirim ke semua pengguna.');
        }

        // Mengirim notifikasi ke masing-masing pengguna yang dipilih atau ke semua pengguna
        foreach ($users as $user) {
            $user->notify(new NewMessageNotification(
                $validated['senderName'],
                $validated['title'],
                $validated['body'],
                $user->id // Sertakan user_id yang relevan
            ));
        }
        try {
            return back()->with('success', 'Notifikasi telah dikirim!');
        } catch (\Illuminate\Session\TokenMismatchException $e) {
            return back()->with('error', 'Gagal!');
        }
    }
}
