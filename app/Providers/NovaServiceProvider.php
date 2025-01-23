<?php

namespace App\Providers;

use App\Http\Middleware\PreventAccessFromTenantDomains;
use App\Http\Middleware\RedirectTenantNovaLoginToAppLogin;
use App\Nova\Dashboards\Main;
use App\Nova\Resources\Central\Lender;
use App\Nova\Resources\Central\LenderContact;
use App\Nova\Resources\Central\Tenant;
use App\Nova\Resources\Tenant\Application;
use App\Nova\Resources\Tenant\Formula;
use App\Nova\Resources\Tenant\Group;
use App\Nova\Resources\Tenant\ReferralHub;
use App\Nova\Resources\Tenant\ReferralHubAgreement;
use App\Nova\Resources\Tenant\ReferralHubAgreementTerms;
use App\Nova\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Kaiserkiwi\NovaQueueManagement\Resources\FailedJob;
use Kaiserkiwi\NovaQueueManagement\Resources\Job;
use Laravel\Nova\Menu\MenuItem;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Visanduma\NovaTwoFactor\NovaTwoFactor;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        Nova::mainMenu(function () {
            $admin = [
                MenuSection::dashboard(Main::class)->icon('chart-bar'),

                MenuSection::make('Lenders', [
                    MenuItem::resource(Lender::class),
                    MenuItem::resource(LenderContact::class),
                ])->icon('cash'),

                MenuSection::make('Admin', [
                    MenuItem::resource(User::class),
                    MenuItem::resource(Tenant::class),
                ])->icon('briefcase'),

                MenuSection::make(config('nova-two-factor.menu_text'))
                    ->path('/nova-two-factor')
                    ->icon(config('nova-two-factor.menu_icon')),

                MenuSection::make('Queues', [
                    MenuItem::resource(Job::class),
                    MenuItem::resource(FailedJob::class),
                ])
                    ->icon('chip'),
            ];

            $tenant = [
                MenuSection::resource(User::class)->icon('user'),
                MenuSection::resource(Group::class)->icon('user-group'),
                MenuSection::resource(Application::class)->icon('clipboard-list'),

                MenuSection::make('Referral Hubs', [
                    MenuItem::resource(ReferralHub::class)->name('Hubs'),
                    MenuItem::resource(ReferralHubAgreementTerms::class)->name('Agreement Terms'),
                    MenuItem::resource(ReferralHubAgreement::class)->name('Agreements'),
                ]),

                MenuSection::make('Content', [
                    MenuItem::resource(Formula::class)->name('Formulas'),
                ])->icon('book-open'),
            ];

            $base = [
                MenuSection::make('Documentation', [
                    MenuItem::make('Developer')->path('https://nodifi.cloud/docs/1.0/setup')->external()->openInNewTab(),
                    MenuItem::make('API')->path('https://app.nodifi.cloud/api/docs/v1/')->external()->openInNewTab(),
                ])->icon('desktop-computer'),
            ];

            if (tenancy()->initialized) {
                return array_merge($tenant, $base);
            }

            return array_merge($admin, $base);
        });

        Nova::withBreadcrumbs();
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     */
    public function tools(): array
    {
        return collect()
            ->unless(tenancy()->initialized, fn (Collection $tools) => $tools->merge([
                new NovaTwoFactor(),
                new \Kaiserkiwi\NovaQueueManagement\Tool(),
            ]))
            ->all();
    }

    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Register the Nova routes.
     */
    protected function routes(): void
    {
        Nova::routes()
            ->withAuthenticationRoutes([InitializeTenancyByDomain::class, RedirectTenantNovaLoginToAppLogin::class, PreventAccessFromTenantDomains::class, 'universal', 'web', 'nova'])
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
            return tenancy()->initialized ? $user->hasRole('admin') : true;
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     */
    protected function dashboards(): array
    {
        return [
            new Main(),
        ];
    }

    protected function resources()
    {
        Nova::resourcesIn(match (true) {
            tenancy()->initialized => app_path('Nova/Resources/Tenant'),
            default => app_path('Nova/Resources/Central'),
        });

        Nova::resources([
            User::class,
        ]);
    }
}
