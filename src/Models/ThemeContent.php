<?php

namespace LaraFlux\CmsCore\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ThemeContent extends Model
{
    protected $casts = [
        'section_content' => 'object',
    ];

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget('themeContents');
        });

        static::deleted(function (): void {
            Cache::forget('themeContents');
        });
    }
}
