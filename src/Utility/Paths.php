<?php

namespace ByTIC\AdminBase\Utility;

use ByTIC\AdminBase\AdminBase;

/**
 * Class Paths
 * @package ByTIC\AdminBase\Utility
 */
class Paths
{
    /**
     * @param $path
     * @param $theme
     * @return string
     */
    public static function themePath($path, $theme = null)
    {
        return static::themeBase($theme) . $path;
    }

    /**
     * @param $theme
     * @return string
     */
    public static function themeBase($theme = null)
    {
        $theme = $theme ?: AdminBase::theme();
        return static::themesBase() . DIRECTORY_SEPARATOR . $theme;
    }

    /**
     * @return string
     */
    public static function themesBase(): string
    {
        return static::base() . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'themes';
    }

    public static function base(): string
    {
        return dirname(__DIR__, 2);
    }

    public static function config(string $path = ''): string
    {
        return static::base() . DIRECTORY_SEPARATOR . 'config' . $path;
    }
}
