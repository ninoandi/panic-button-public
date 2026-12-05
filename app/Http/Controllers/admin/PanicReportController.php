<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PanicReport;

class PanicReportController extends Controller
{
    /**
     * Menampilkan daftar laporan panic.
     */
    public function index()
    {
        $reports = PanicReport::with('user')
            ->latest('reported_at')
            ->paginate(10);

        return view('admin.panic.index', compact('reports'));
    }

    /**
     * Menampilkan detail laporan panic.
     */
    public function show(PanicReport $panicReport)
    {
        $panicReport->load('user');

        return view('admin.panic.show', compact('panicReport'));
    }
}