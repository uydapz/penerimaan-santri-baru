<?php

namespace App\Http\Controllers;

use App\Models\{Payment, Registration, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $countReg = Registration::count();
        $countNotifPay = Payment::where('status_payment', '0')
        ->whereNotNull('bukti_tf')
        ->count();


        $countFixed = User::whereHas('fams.pay', function ($query) {
            $query->where('bukti_tf', '!=', null)
                ->where(function ($query) {
                    $query->where('keterangan', null)
                        ->where('status_payment', 1);
                })
                ->orWhere(function ($query) {
                    $query->where('keterangan', '!=', null);
                });
        })->count();

        $pendaftarHariIni = Registration::whereDate('created_at', now()->toDateString())->count();
        $pendaftarKemarin = Registration::whereDate('created_at', now()->subDay()->toDateString())->count();

        if ($pendaftarKemarin > 0) {
            $persentase = (($pendaftarHariIni - $pendaftarKemarin) / $pendaftarKemarin) * 100;
        } else {
            $persentase = $pendaftarHariIni > 0 ? 100 : 0; // Jika hari sebelumnya 0, maka dianggap 100% naik atau 0% jika tetap nol
        }

        return view('components.pages.Dashboard', [
            'title' => 'Home',
            'persentase' => abs($persentase),
            'status' => $persentase >= 0 ? 'meningkat' : 'menurun',
            'countReg' => $countReg,
            'countNotifPay' => $countNotifPay,
            'countFixed' => $countFixed,
        ]);
    }

    public function login()
    {
        return view('components.pages.Login', [
            'title' => 'Login Please',
        ]);
    }

    public function authanticate(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('email', $credentials['login']) 
            ->orWhere('name', $credentials['login'])
            ->first();

            if ($user) {
                if (Auth::attempt(['email' => $user->email, 'password' => $credentials['password']]) ||
                    Auth::attempt(['name' => $user->name, 'password' => $credentials['password']])) {
                    
                    $request->session()->regenerate();
                    return redirect('dashboard/home');
                }
            }

        return redirect()->back()->withErrors('error', 'Email / Username atau Password Salah');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('message', 'Sukses, Anda Telah Logout');
    }
}
