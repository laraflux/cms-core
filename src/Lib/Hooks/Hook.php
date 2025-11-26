<?php

namespace LaraFlux\CmsCore\Lib\Hooks;

class Hook
{
    public static array $bodyClasses = [];
    public static array $includeInBody = [];

    public static function addBodyClass(string $className): void
    {
        self::$bodyClasses[] = $className;
    }

    public static function getBodyClasses(): string
    {
        return collect(self::$bodyClasses)->implode(' ');
    }

    public static function addViewFileInBody(string $viewFile): void
    {
        self::$includeInBody[] = $viewFile;
    }

    /**
     * @return array<int, string>
     */
    public static function getViewFileInBody(): array
    {
        return self::$includeInBody;
    }
}
