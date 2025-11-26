<?php

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use LaraFlux\CmsCore\Contracts\AddonManager;
use LaraFlux\CmsCore\Lib\Hooks\Hook;
use LaraFlux\CmsCore\Lib\ThemeConfig;
use LaraFlux\CmsCore\Models\Addon;
use LaraFlux\CmsCore\Models\BasicSetting;
use LaraFlux\CmsCore\Models\File;
use LaraFlux\CmsCore\Models\SectionPusher;
use LaraFlux\CmsCore\Models\Theme;
use LaraFlux\CmsCore\Models\ThemeContent;

if (!function_exists('cms_version')) {
    function cms_version(): string
    {
        return '1.0.0';
    }
}

if (!function_exists('has_addon')) {
    function has_addon(string $key): bool
    {
        return app()->bound(AddonManager::class)
            ? app(AddonManager::class)->has($key)
            : false;
    }
}

if (!function_exists('menuActive')) {
    function menuActive(string $routeName): array
    {
        if (request()->routeIs($routeName)) {
            return ['sidebar-menu-active', 'child-menu-active'];
        }

        return ['', ''];
    }
}

if (!function_exists('get_active_addons')) {
    function get_active_addons()
    {
        return Addon::where('status', 1)->get();
    }
}

if (!function_exists('get_active_theme')) {
    function get_active_theme()
    {
        return Theme::where('status', 1)
            ->where('nickname', get_option('active_theme'))
            ->first();
    }
}

if (!function_exists('sl_for_table')) {
    function sl_for_table($data, $loop)
    {
        return ($data->currentPage() - 1) * $data->perPage() + $loop->iteration;
    }
}

if (!function_exists('get_option')) {
    function get_option(string $key)
    {
        return BasicSetting::where('option_key', $key)->first()?->option_value;
    }
}

if (!function_exists('set_option')) {
    function set_option(string $key, mixed $value): void
    {
        $setting = BasicSetting::where('option_key', $key)->first() ?? new BasicSetting();
        $setting->option_key = $key;
        $setting->option_value = $value;
        $setting->save();
    }
}

if (!function_exists('remove_option')) {
    function remove_option(string $key): void
    {
        BasicSetting::where('option_key', $key)->delete();
    }
}

if (!function_exists('add_body_class')) {
    function add_body_class(string $className): void
    {
        Hook::addBodyClass($className);
    }
}

if (!function_exists('get_body_classes')) {
    function get_body_classes(): string
    {
        return Hook::getBodyClasses();
    }
}

if (!function_exists('add_view_file_in_body')) {
    function add_view_file_in_body(string $viewFile): void
    {
        Hook::addViewFileInBody($viewFile);
    }
}

if (!function_exists('get_view_file_in_body')) {
    function get_view_file_in_body(): array
    {
        return Hook::getViewFileInBody();
    }
}

if (!function_exists('register_pages')) {
    function register_pages(array $pages): void
    {
        ThemeConfig::registerPages($pages);
    }
}

if (!function_exists('get_pages')) {
    function get_pages(bool $showOnMenu = true)
    {
        return ThemeConfig::getPages($showOnMenu);
    }
}

if (!function_exists('theme_sections')) {
    function theme_sections()
    {
        $urlPath = request()->path();
        $pageSlug = $urlPath == '/' ? 'home' : $urlPath;
        $configs = ThemeConfig::getConfigs();
        $configs = collect($configs)->filter(function ($section) use ($pageSlug) {
            if ($section['pages'] == '*') {
                return true;
            }

            return in_array($pageSlug, $section['pages']);
        })->sortBy(fn ($item) => $item['position']);

        return $configs;
    }
}

if (!function_exists('get_random_numbers')) {
    function get_random_numbers(int $length = 8): string
    {
        $characters = '1234567890';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }
}

if (!function_exists('theme_configuration')) {
    function theme_configuration(callable $callback): void
    {
        $themeConfig = new ThemeConfig();
        $callback($themeConfig);
    }
}

if (!function_exists('register_pushable_sections')) {
    function register_pushable_sections(string $addonName, array $sections): void
    {
        $themeConfig = new ThemeConfig();
        $themeConfig->setPushAbleSections($addonName, $sections);
    }
}

if (!function_exists('get_content')) {
    function get_content(string $sectionKey, string $fieldKey)
    {
        return (new ThemeConfig())->getContent($sectionKey, $fieldKey);
    }
}

if (!function_exists('load_image')) {
    function load_image(?string $image, bool $isAvatar = false): string
    {
        return file_exists($image ?? '') && is_file($image ?? '')
            ? asset($image)
            : ($isAvatar ? asset('assets/images/avatar.jpg') : asset('assets/images/default.jpg'));
    }
}

if (!function_exists('get_theme_contents')) {
    function get_theme_contents(): Collection
    {
        $contents = Cache::get('themeContents');

        $needsReload = ! $contents instanceof Collection
            || ($contents->first() ?? null) instanceof __PHP_Incomplete_Class;

        if ($needsReload) {
            $theme = get_active_theme();
            $contents = $theme
                ? ThemeContent::where('theme_id', $theme->id)->get()
                : collect();

            try {
                Cache::put('themeContents', $contents);
            } catch (\Throwable $e) {
                // Cache store might be unwritable during installation; ignore.
            }
        }

        return $contents;
    }
}

if (!function_exists('get_theme_content')) {
    function get_theme_content(string $sectionKey, ?string $repeaterKey = null)
    {
        $themeContent = get_theme_contents();
        if ($repeaterKey) {
            return $themeContent->where('repeater_key', $repeaterKey);
        }

        $themeContent = $themeContent->where('section_key', $sectionKey)->where('is_repeater', 0);

        return $themeContent->first();
    }
}

if (!function_exists('file_by_id')) {
    function file_by_id(?int $id): string
    {
        if (! $id) {
            return '/';
        }

        $file = File::find($id);

        return $file?->file_path ?? '/';
    }
}

if (!function_exists('addon_path')) {
    function addon_path(string $addonName = '', string $subPath = ''): string
    {
        $base = base_path('addons');
        $path = $base . ($addonName ? DIRECTORY_SEPARATOR . $addonName : '');

        return $subPath ? $path . DIRECTORY_SEPARATOR . trim($subPath, '/\\') : $path;
    }
}

if (!function_exists('addon_asset')) {
    function addon_asset(string $addon, string $path = ''): string
    {
        return asset("app/Addons/{$addon}/" . ltrim($path, '/'));
    }
}

if (!function_exists('theme_asset')) {
    function theme_asset(string $themeName, string $path = ''): string
    {
        return asset("app/Themes/" . $themeName . "/" . ltrim($path, '/'));
    }
}

if (!function_exists('str_slug')) {
    function str_slug(string $string): string
    {
        return Str::slug($string);
    }
}

if (!function_exists('pushed_section')) {
    function pushed_section(string $addonName, string $sectionName)
    {
        $urlSegments = request()->segments();

        if (count($urlSegments) >= 1) {
            if ($urlSegments[0] == 'admin' && count($urlSegments) >= 4) {
                $pageSlug = $urlSegments[3];
            } else {
                $pageSlug = $urlSegments[0];
            }
        } else {
            $pageSlug = 'home';
        }

        return SectionPusher::where('section_name', $sectionName)
            ->where('addon_name', $addonName)
            ->where('page_slug', $pageSlug)
            ->first();
    }
}

if (!function_exists('systemVersion')) {
    function systemVersion()
    {
        return config('app.version', '1.0');
    }
}


if(!function_exists('set_admin_menu'))
{
    function setMenu($cb) {
        (new LaraFlux\CmsCore\Lib\Admin\Sidenav)->setMenu($cb);
    }
}
