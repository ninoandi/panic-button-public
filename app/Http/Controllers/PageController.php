<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function dashboard(): View
    {
        return view('dashboard.index');
    }

    public function rekap(): View
    {
        return view('rekap.index');
    }

    public function user(): View
    {
        return view('user.index');
    }

    public function stats(): View
    {
        return view('stats.index');
    }

    public function detailPerumahan(): View
    {
        return view('detail.perumahan');
    }

    public function detailGrafik(): View
    {
        return view('detail.grafik');
    }
}
