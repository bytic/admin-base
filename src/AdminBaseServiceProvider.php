<?php

declare(strict_types=1);

namespace ByTIC\AdminBase;

use ByTIC\PackageBase\BaseBootableServiceProvider;

class AdminBaseServiceProvider extends BaseBootableServiceProvider
{
    public const NAME = 'admin-base';

    public function register()
    {
    }

    public function provides()
    {
        return [];
    }
}
