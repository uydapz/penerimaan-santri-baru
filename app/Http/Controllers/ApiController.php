<?php

namespace App\Http\Controllers;

use App\Models\{Registration};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use NumberFormatter;

class ApiController extends Controller
{
    public function getDataSantri()
    {
        // Ambil tanggal hari ini
        $today = Carbon::today();

        // Ambil jumlah pendaftaran per hari selama 7 hari terakhir
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            // Hitung tanggalnya
            $date = $today->copy()->subDays($i)->format('Y-m-d');
            $count = Registration::whereDate('created_at', $date)->count();
            $data['labels'][] = Carbon::parse($date)->format('d M');
            $data['data'][] = $count;
        }

        return response()->json($data);
    }

    public function getPaymentGrowth()
    {
        // Mendapatkan tanggal hari ini
        $today = Carbon::now()->startOfDay(); // Mulai dari tengah malam
        $endOfDay = Carbon::now()->endOfDay(); // Sampai dengan akhir hari
    
        // Pembayaran pada hari ini (Non Formal)
        $todayNonFormalPayment = Registration::where('jenjang_pendidikan', 'Non Formal')
            ->join('payments', 'payments.registrations_id', '=', 'registrations.id')
            ->whereBetween('payments.created_at', [$today, $endOfDay])
            ->whereHas('user.fams.pay', function ($query) {
                $query->where('status_payment', 1);
            })
            ->sum(DB::raw('CASE WHEN jenjang_pendidikan = "Non Formal" THEN 4995000 ELSE 0 END'));
    
        // Pembayaran pada hari ini (Lainnya)
        $todayOtherPayment = Registration::where('jenjang_pendidikan', '!=', 'Non Formal')
            ->join('payments', 'payments.registrations_id', '=', 'registrations.id')
            ->whereBetween('payments.created_at', [$today, $endOfDay])
            ->whereHas('user.fams.pay', function ($query) {
                $query->where('status_payment', 1);
            })
            ->sum(DB::raw('CASE WHEN jenjang_pendidikan != "Non Formal" THEN 5030000 ELSE 0 END'));
    
        // Kirimkan data tanpa format Rupiah (angka mentah)
        $data = [
            'labels' => ['Non Formal', 'Formal'], // Nama kategori
            'series' => [
                [
                    'name' => 'Pembayaran Non Formal',
                    'data' => [$todayNonFormalPayment] // Data pembayaran Non Formal dalam angka mentah
                ],
                [
                    'name' => 'Pembayaran Lainnya',
                    'data' => [$todayOtherPayment] // Data pembayaran lainnya dalam angka mentah
                ]
            ]
        ];
    
        return response()->json($data);
    }
    
    
}
