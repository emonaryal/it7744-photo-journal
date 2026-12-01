<?php

use App\Services\FileCleanup;
use Illuminate\Support\Facades\Artisan;

Artisan::command('photos:clean', function () {
    $this->info(FileCleanup::run().' obsolete image files removed.');
});