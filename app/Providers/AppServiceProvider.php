<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Blade::component('components.templates.GlobalLayouts', 'GlobalLayout');
        Blade::component('components.templates.DashboardGlobalLayouts', 'DashGlobeLayout');
        Blade::component('components.molecules.Navbar', 'Navbar');
        Blade::component('components.molecules.Footer', 'Footer');
        Blade::component('components.molecules.DashboardSidebar', 'DashSide');
        Blade::component('components.molecules.DashboardNavbar', 'DashNav');
        Blade::component('components.molecules.DashboardFooter', 'DashFoot');
        Blade::component('components.organisms.Heroes', 'Hero');
        Blade::component('components.atoms.CheckValidate', 'CheckVal');
        Blade::component('components.atoms.Alert', 'Alert');
        Blade::component('components.atoms.ModalDetailPayment', 'ModTeilPay');
        Blade::component('components.atoms.MarkPages', 'MarkPages');
        Blade::component('components.atoms.Apiarea', 'Apiarea');
        Blade::component('components.pages.AdmIndexDashboard', 'admindexdash');
        Blade::component('components.pages.CliIndexDashboard', 'cliindexdash');
        Blade::component('components.pages.CliPaymentDashboard', 'clipaydash');
        Blade::component('components.pages.AdmPaymentDashboard', 'admpaydash');
    }
}
