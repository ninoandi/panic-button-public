<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('panicbutton:info', function () {
    $this->info('Panic Button Laravel + Firebase project is ready.');
})->purpose('Display Panic Button project information');
