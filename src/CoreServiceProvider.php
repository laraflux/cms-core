<?php

namespace LaraFlux\CmsCore;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use LaraFlux\CmsCore\Contracts\AddonManager;
use LaraFlux\CmsCore\Support\NullAddonManager;

class CoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/cms.php', 'cms');

        $this->app->singleton(
            AddonManager::class,
            NullAddonManager::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/cms_admin.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/cms_public.php');

        $viewsPath = __DIR__ . '/../resources/views';
        $this->loadViewsFrom($viewsPath, 'cms');
        View::addLocation($viewsPath);

        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'cms');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->publishes([__DIR__ . '/../config/cms.php' => config_path('cms.php')], 'cms-config');
        $this->publishes([$viewsPath => resource_path('views/vendor/cms')], 'cms-views');
        $this->publishes([__DIR__ . '/../resources/lang' => lang_path('vendor/cms')], 'cms-lang');
        $this->publishes([__DIR__ . '/../resources/assets' => public_path('vendor/cms')], 'cms-assets');
    }
}
