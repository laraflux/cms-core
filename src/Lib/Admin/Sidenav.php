<?php

namespace LaraFlux\CmsCore\Lib\Admin;

class Sidenav
{
    public static array $menus = [];

    private array $tempMenu = [];
    private bool $hasSubmenu = false;
    private array $tempSubmenu = [];
    private array $submenus = [];

    public static function sortedMenus(): array
    {
        return collect(self::$menus)->sortBy('position')->toArray();
    }

    public function setMenu(callable $callback): self
    {
        $callback($this);
        $menus = array_merge(self::$menus, [$this->tempMenu]);
        self::$menus = $menus;
        $this->tempMenu = [];
        $this->submenus = [];

        return $this;
    }

    public function setSubmenu(callable $callback): self
    {
        $this->hasSubmenu = true;
        $callback($this);
        $this->submenus = array_merge($this->submenus, [$this->tempSubmenu]);
        $this->tempMenu['submenus'] = $this->submenus;
        $this->tempSubmenu = [];
        $this->hasSubmenu = false;

        return $this;
    }

    public function position(int $position): self
    {
        $this->tempMenu['position'] = $position;

        return $this;
    }

    public function name(string $name): self
    {
        if ($this->hasSubmenu) {
            $this->tempSubmenu['name'] = $name;
        } else {
            $this->tempMenu['name'] = $name;
        }

        return $this;
    }

    public function icon(string $icon): self
    {
        $this->tempMenu['icon'] = $icon;

        return $this;
    }

    public function route(string $route, mixed $param = null): self
    {
        if ($this->hasSubmenu) {
            $this->tempSubmenu['route'] = $route;
        } else {
            $this->tempMenu['route'] = $route;
        }

        if ($param) {
            if ($this->hasSubmenu) {
                $this->tempSubmenu['route_param'] = $param;
            } else {
                $this->tempMenu['route_param'] = $param;
            }
        }

        return $this;
    }

    public function menuActive(string $className): self
    {
        $this->tempMenu['menu_active'] = $className;

        return $this;
    }
}
