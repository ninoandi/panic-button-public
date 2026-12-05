<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PanicReport;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua laporan panic
        $totalPanic = PanicReport::count();

        // Laporan dengan status pending
        $pendingPanic = PanicReport::where(
            'status',
            'pending'
        )->count();

        // Laporan yang sedang diproses
        $processingPanic = PanicReport::where(
            'status',
            'diproses'
        )->count();

        // Laporan yang sudah selesai
        $completedPanic = PanicReport::where(
            'status',
            'selesai'
        )->count();

        return view('admin.dashboard', compact(
            'totalPanic',
            'pendingPanic',
            'processingPanic',
            'completedPanic'
        ));
    }
}