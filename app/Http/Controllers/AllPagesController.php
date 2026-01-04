<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AllPagesController extends Controller
{
    public function prokus(){
        return view('components.pages.Prokus',[
            'title' => 'Program Khusus',
        ]);
    }

    public function sispen(){
        return view('components.pages.Sispen',[
            'title' => 'Sistem Pendidikan',
        ]);
    }

    public function pengajar(){
        return view('components.pages.Pengajar',[
            'title' => 'Tenaga Pegajar',
        ]);
    }

    public function kitab(){
        return view('components.pages.Kitab',[
            'title' => 'Kitab Kitab Kajian',
        ]);
    }

    public function aktivitas(){
        return view('components.pages.Aktivitas',[
            'title' => 'Aktivitas Santri',
        ]);
    }
}
