<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\FirebaseService;

class DashboardController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index()
    {
        $status = $this->firebase
            ->database()
            ->getReference('devices/device001/command/buzzer')
            ->getValue();

        return view('user.dashboard', compact('status'));
    }
}