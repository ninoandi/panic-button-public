<?php

namespace App\Services;

use Kreait\Laravel\Firebase\Facades\Firebase;

class FirebaseService
{
    public function database()
    {
        return Firebase::database();
    }
}