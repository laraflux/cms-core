<?php

namespace LaraFlux\CmsCore\Models;

use Illuminate\Database\Eloquent\Model;

class AdminPasswordReset extends Model
{
    protected $fillable = [
        'email', 'code', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}

