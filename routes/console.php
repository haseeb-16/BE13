<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('be13:info', function () {
    $this->info('BE13 Employee Management System is ready.');
})->purpose('Display BE13 project information');
