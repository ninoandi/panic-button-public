<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;

class TestController extends Controller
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

        return view('test', compact('status'));
    }

    public function on()
    {
        $this->firebase
            ->database()
            ->getReference('devices/device001/command')
            ->update([
                'buzzer' => true
            ]);

        return redirect('/');
    }

    public function off()
    {
        $this->firebase
            ->database()
            ->getReference('devices/device001/command')
            ->update([
                'buzzer' => false
            ]);

        return redirect('/');
    }
}