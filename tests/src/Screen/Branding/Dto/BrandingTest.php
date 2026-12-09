<?php

namespace ByTIC\AdminBase\Tests\Screen\Branding\Dto;

use ByTIC\AdminBase\Screen\Branding\Dto\Branding;
use ByTIC\AdminBase\Tests\AbstractTest;

class BrandingTest extends AbstractTest
{
    public function testLogoSubheaderUsesSectionName(): void
    {
        $section = new class () {
            public function getName(): string
            {
                return 'Events';
            }
        };
        $branding = $this->brandingWithSection($section)->withHeaderLogo('/logo.svg');

        self::assertTrue($branding->hasHeaderLogo());
        self::assertSame('Events', $branding->getLogoSubheader());

        $branding->withShowLogoSubheader(false);
        self::assertNull($branding->getLogoSubheader());
    }

    public function testLogoSubheaderRequiresLogo(): void
    {
        $branding = (new Branding())->withHeaderLogo('');

        self::assertFalse($branding->hasHeaderLogo());
        self::assertNull($branding->getLogoSubheader());
    }

    public function testLogoSubheaderFallsBackToName(): void
    {
        $branding = $this->brandingWithSection(null)->withName('Backoffice')->withHeaderLogo('/logo.svg');

        self::assertSame('Backoffice', $branding->getLogoSubheader());
    }

    private function brandingWithSection($section): Branding
    {
        return new class ($section) extends Branding {
            public function __construct(private $testSection)
            {
                parent::__construct();
            }

            protected function generateSection()
            {
                return $this->testSection;
            }
        };
    }
}
