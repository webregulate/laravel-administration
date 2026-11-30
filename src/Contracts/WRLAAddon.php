<?php

namespace WebRegulate\LaravelAdministration\Contracts;

use WebRegulate\LaravelAdministration\Classes\ManageableModel;
use WebRegulate\LaravelAdministration\Classes\NavigationItems\NavigationItem;

interface WRLAAddon
{
    /**
     * @return list<class-string<ManageableModel>>
     */
    public function manageableModels(): array;

    public function registerAdminRoutes(): void;

    /**
     * @return list<NavigationItem|list<NavigationItem>>
     */
    public function navigationItems(): array;
}
