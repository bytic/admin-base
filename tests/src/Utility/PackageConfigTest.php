<?php

namespace ByTIC\AdminBase\Tests\Utility;

use ByTIC\AdminBase\Tests\AbstractTest;
use ByTIC\AdminBase\Utility\PackageConfig;

class PackageConfigTest extends AbstractTest
{
    public function testFallsBackToPackageDefaults(): void
    {
        self::assertSame('bootstrap5', PackageConfig::theme());
        self::assertTrue(PackageConfig::headerSection());
        self::assertFalse(PackageConfig::headerSectionsMenu());
        self::assertNull(PackageConfig::headerLogo());
        self::assertTrue(PackageConfig::headerLogoSubheader());
        self::assertSame('fallback', PackageConfig::value('header.missing', 'fallback'));
    }
}
