<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArsipController extends Controller
{
    public function santriDaftar()
    {
        $reg = Registration::with(['pay', 'user'])
        ->whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('payments')
                ->whereColumn('payments.registrations_id', 'registrations.id')
                ->whereNotNull('bukti_tf')
                ->where(function ($q) {
                    $q->whereNull('keterangan')
                        ->where('status_payment', 1)
                        ->orWhereNotNull('keterangan');
                });
        })
        ->paginate(10);
    
        return view('components.pages.SantriDaftar', [
            'title' => 'Santri Daftar',
            'reg' => $reg
        ]);
    }

    public function santriTetap()
    {
        $reg = Registration::with(['pay','user'])
            ->whereHas('pay', function ($query) {
                $query->whereNotNull('bukti_tf')
                    ->where(function ($q) {
                        $q->whereNull('keterangan')
                            ->where('status_payment', 1)
                            ->orWhereNotNull('keterangan');
                    });
            })
            ->paginate(10);

        return view('components.pages.SantriTetap', [
            'title' => 'Santri Tetap',
            'reg' => $reg
        ]);
    }
}
