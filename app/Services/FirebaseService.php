<?php

namespace App\Services;

use Kreait\Laravel\Firebase\Facades\Firebase;

class FirebaseService
{
    /**
     * Mengambil koneksi Firebase Realtime Database
     */
    public function database()
    {
        return Firebase::database();
    }

    /**
     * Mengambil data satu device
     */
    public function getDevice($deviceId)
    {
        return $this->database()
            ->getReference('devices/' . $deviceId)
            ->getValue();
    }

    /**
     * Mengupdate data device
     */
    public function updateDevice($deviceId, array $data)
    {
        return $this->database()
            ->getReference('devices/' . $deviceId)
            ->update($data);
    }
}