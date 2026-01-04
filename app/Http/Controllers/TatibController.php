<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TatibController extends Controller
{
    public function index(){
        return view('components.pages.Tatib',[
            'title' => 'Tata Tertib',
        ]);
    }
}
