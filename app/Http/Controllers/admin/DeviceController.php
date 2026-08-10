<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirebaseService;

class DeviceController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Menampilkan detail device
     */
    public function detail($device)
    {
        $deviceData = $this->firebase->getDevice($device);

        return view('admin.devices.detail', [
            'device' => $deviceData,
        ]);
    }

    /**
     * Menampilkan form edit device
     */
    public function edit($device)
    {
        $deviceData = $this->firebase->getDevice($device);

        return view('admin.devices.edit', [
            'device' => $deviceData,
        ]);
    }

    /**
     * Menyimpan perubahan device
     */
    public function update(Request $request, $device)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $this->firebase->updateDevice($device, $validated);

        return redirect()
            ->route('admin.device.detail', $device)
            ->with('success', 'Informasi device berhasil diperbarui.');
    }
}