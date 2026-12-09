<?php

namespace ByTIC\AdminBase\Screen\Branding\Dto;

use ByTIC\AdminBase\Utility\PackageConfig;

/**
 *
 */
class Branding
{
    protected $name = 'Admin';

    protected $logo = null;

    protected $section;

    protected bool $showSection = true;

    protected ?string $headerLogo = null;

    protected bool $showLogoSubheader = true;

    public function __construct()
    {
        if (function_exists('config') && app()->has('config')) {
            $this->name = config('app.name', 'Admin');
        }
        $this->showSection = PackageConfig::headerSection();
        $this->headerLogo = PackageConfig::headerLogo();
        $this->showLogoSubheader = PackageConfig::headerLogoSubheader();
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     * @return Branding
     */
    public function withName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return null
     */
    public function getLogo()
    {
        return $this->logo;
    }

    /**
     * @param null $logo
     * return Branding
     */
    public function withLogo($logo): self
    {
        $this->logo = $logo;
        return $this;
    }

    public function hasLogo(): bool
    {
        return !empty($this->logo);
    }

    public function getSection()
    {
        if (!isset($this->section)) {
            $this->section = $this->generateSection();
        }
        return $this->section;
    }

    protected function generateSection()
    {
        if (!function_exists('app')) {
            return null;
        }
        if (false == app()->has('mvc.sections')) {
            return null;
        }
        return app('mvc.sections')->getCurrent();
    }

    public function getHeaderLogo(): ?string
    {
        return $this->headerLogo;
    }

    public function withHeaderLogo(?string $logo): self
    {
        $this->headerLogo = empty($logo) ? null : $logo;
        return $this;
    }

    public function hasHeaderLogo(): bool
    {
        return $this->headerLogo !== null;
    }

    public function showSection(): bool
    {
        return $this->showSection;
    }

    public function withShowSection(bool $show): self
    {
        $this->showSection = $show;
        return $this;
    }

    public function showLogoSubheader(): bool
    {
        return $this->showLogoSubheader;
    }

    public function withShowLogoSubheader(bool $show): self
    {
        $this->showLogoSubheader = $show;
        return $this;
    }

    /**
     * Section name displayed as subtitle under the header logo.
     */
    public function getLogoSubheader(): ?string
    {
        if (!$this->hasHeaderLogo() || !$this->showLogoSubheader) {
            return null;
        }
        $section = $this->getSection();
        if (is_object($section) && method_exists($section, 'getName')) {
            return $section->getName();
        }
        return $this->name;
    }
}
