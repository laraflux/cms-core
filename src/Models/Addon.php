<?php

namespace LaraFlux\CmsCore\Models;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $fillable = [
        'name',
        'nickname',
        'version',
        'required_addons',
        'description',
        'is_free',
        'status',
    ];

    protected $casts = ['required_addons'=>'object'];
}
