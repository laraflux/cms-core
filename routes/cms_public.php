<?php

use Illuminate\Support\Facades\Route;

Route::middleware(config('cms.public_middleware'))
    ->prefix(config('cms.route_prefix'))
    ->group(function () {
        // public-facing cms routes later
    });
