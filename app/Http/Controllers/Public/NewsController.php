<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kursu;
use App\Models\Polisia;

class NewsController extends Controller
{
    public function index()
    {
        $kursus = Kursu::latest()->get();
        $polisia = Polisia::with(['unidade', 'departamentu', 'diviza'])->latest()->get();

        return view('public.news', compact('kursus', 'polisia'));
    }
}
