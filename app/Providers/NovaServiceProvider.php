<?php

namespace App\Providers;

use App\Nova\Dashboards\Main;
use App\Nova\Lender;
use App\Nova\Tenant;
use App\Nova\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Menu\MenuItem;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;
use Visanduma\NovaTwoFactor\NovaTwoFactor;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        Nova::mainMenu(function (Request $request) {
            return [
                MenuSection::dashboard(Main::class)->icon('chart-bar'),

                MenuSection::make('Lenders', [
                    MenuItem::resource(Lender::class),
                ])->icon('cash'),

                MenuSection::make('Admin', [
                    MenuItem::resource(User::class),
                    MenuItem::resource(Tenant::class),
                ])->icon('briefcase'),
                MenuSection::make('Docs', [
                    MenuItem::make('Developer')->path('/docs/1.0/setup')->external()->openInNewTab(),
                    MenuItem::make('API')->path('https://nodifi.nodifidata.com/api/docs/v1/')->external()->openInNewTab(),
                ])->icon('library'),
                MenuSection::make(config('nova-two-factor.menu_text'))
                    ->path('/nova-two-factor')
                    ->icon(config('nova-two-factor.menu_icon')),

            ];
        });

        Nova::withBreadcrumbs();
    }

    /**
     * Register the Nova routes.
     */
    protected function routes(): void
    {
        Nova::routes()
            ->withAuthenticationRoutes()
            ->withPasswordResetRoutes()
            ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewNova', function ($user) {
            return true;
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     */
    protected function dashboards(): array
    {
        return [
            new Main,
        ];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     */
    public function tools(): array
    {
        return [
            new NovaTwoFactor(),
        ];
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
