<?php

declare(strict_types=1);

namespace ByTIC\AdminBase\Utility;

use ByTIC\AdminBase\AdminBaseServiceProvider;

class PackageConfig extends \ByTIC\PackageBase\Utility\PackageConfig
{
    public const HEADER_SECTION = 'section';
    public const HEADER_SECTIONS_MENU = 'sections_menu';
    public const HEADER_LOGO = 'logo';
    public const HEADER_LOGO_SUBHEADER = 'logo_subheader';

    protected $name = AdminBaseServiceProvider::NAME;

    protected static ?array $defaults = null;

    public static function configPath(): string
    {
        return Paths::config('/admin-base.php');
    }

    /**
     * Reads a value from the application config, falling back to the package defaults.
     */
    public static function value(string $type, $default = null)
    {
        return static::instance()->getWithDefaults($type, $default);
    }

    public static function theme(): string
    {
        return (string) static::value('theme', 'bootstrap5');
    }

    public static function headerSection(): bool
    {
        return (bool) static::value('header.' . self::HEADER_SECTION, true);
    }

    public static function headerSectionsMenu(): bool
    {
        return (bool) static::value('header.' . self::HEADER_SECTIONS_MENU, false);
    }

    public static function headerLogo(): ?string
    {
        $logo = static::value('header.' . self::HEADER_LOGO);

        return empty($logo) ? null : (string) $logo;
    }

    public static function headerLogoSubheader(): bool
    {
        return (bool) static::value('header.' . self::HEADER_LOGO_SUBHEADER, true);
    }

    public static function defaults(): array
    {
        if (static::$defaults === null) {
            static::$defaults = require static::configPath();
        }

        return static::$defaults;
    }

    public function getWithDefaults(string $key, $default = null)
    {
        $value = $this->get($key, $this);
        if ($value !== $this) {
            return $value instanceof \Nip\Config\Config ? $value->toArray() : $value;
        }

        $value = static::defaults();
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}
