<?php

namespace App\Http\Controllers;

use App\Models\PanicReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanicController extends Controller
{
    /**
     * Menampilkan form panic button.
     */
    public function create()
    {
        return view('panic.create');
    }

    /**
     * Menyimpan laporan panic.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_type' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'emergency_level' => [
                'required',
                'in:rendah,sedang,tinggi,kritis',
            ],

            'latitude' => [
                'nullable',
                'numeric',
            ],

            'longitude' => [
                'nullable',
                'numeric',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'photo' => [
                'nullable',
                'image',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | User yang sedang login
        |--------------------------------------------------------------------------
        */

        $validated['user_id'] = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Status awal
        |--------------------------------------------------------------------------
        */

        $validated['status'] = 'pending';

        /*
        |--------------------------------------------------------------------------
        | Priority mengikuti tingkat darurat
        |--------------------------------------------------------------------------
        */

        $validated['priority'] = match ($validated['emergency_level']) {

            'rendah' => 'rendah',

            'sedang' => 'sedang',

            'tinggi' => 'tinggi',

            'kritis' => 'kritis',

        };

        /*
        |--------------------------------------------------------------------------
        | Waktu laporan
        |--------------------------------------------------------------------------
        */

        $validated['reported_at'] = now();

        /*
        |--------------------------------------------------------------------------
        | Upload foto
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('photo')) {

            $validated['photo'] = $request
                ->file('photo')
                ->store('panic-reports', 'public');

        }

        /*
        |--------------------------------------------------------------------------
        | Simpan laporan
        |--------------------------------------------------------------------------
        */

        PanicReport::create($validated);

        /*
        |--------------------------------------------------------------------------
        | Redirect setelah berhasil
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('panic.success')
            ->with(
                'success',
                'Laporan darurat berhasil dikirim.'
            );
    }

    /**
     * Halaman laporan berhasil.
     */
    public function success()
    {
        return view('panic.success');
    }
}