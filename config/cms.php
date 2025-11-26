<?php

return [
    'route_prefix'      => env('CMS_ROUTE_PREFIX', 'admin'),
    'admin_middleware'  => ['web', 'admin', 'demo'],
    'public_middleware' => ['web'],
];
