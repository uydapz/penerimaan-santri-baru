<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\SantriExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function exportSantri()
    {
        return Excel::download(new SantriExport, 'data_santri.xlsx');
    }
}
