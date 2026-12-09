<?php

namespace ByTIC\AdminBase;

use ByTIC\AdminBase\Utility\PackageConfig;

/**
 * Class AdminBase
 * @package ByTIC\AdminBase
 */
class AdminBase
{
    protected static $theme = null;

    /**
     * @param null $theme
     * @return string
     */
    public static function theme($theme = null)
    {
        if ($theme !== null) {
            static::$theme = $theme;
        }
        if (static::$theme === null) {
            static::$theme = PackageConfig::theme();
        }
        return static::$theme;
    }
}
