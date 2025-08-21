<?php

namespace App\Providers;

use App\Http\Middleware\InitializeTenancyByPlatformContextOrDomain;
use App\Http\Middleware\PreventAccessFromTenantDomains;
use App\Http\Middleware\RedirectTenantNovaLoginToAppLogin;
use App\Http\Middleware\ResolvePlatformContext;
use App\Nodifi\Enum\RoleName;
use App\Nova\Dashboards\Main;
use App\Nova\Resources\Central\Lender;
use App\Nova\Resources\Central\LenderContact;
use App\Nova\Resources\Central\Tenant;
use App\Nova\Resources\Passport\Client;
use App\Nova\Resources\Tenant\Application;
use App\Nova\Resources\Tenant\BankStatementCallback;
use App\Nova\Resources\Tenant\BankStatementRequest;
use App\Nova\Resources\Tenant\Formula;
use App\Nova\Resources\Tenant\Group;
use App\Nova\Resources\Tenant\InsightsInteractionPrompt;
use App\Nova\Resources\Tenant\IntroducerGroup;
use App\Nova\Resources\Tenant\IntroducerUser;
use App\Nova\Resources\Tenant\Lender as TenantLender;
use App\Nova\Resources\Tenant\ReferralHub;
use App\Nova\Resources\Tenant\ReferralHubAgreement;
use App\Nova\Resources\Tenant\ReferralHubAgreementTerms;
use App\Nova\User;
use App\Quotes\Nova\Resources\Rates;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Kaiserkiwi\NovaQueueManagement\Resources\FailedJob;
use Kaiserkiwi\NovaQueueManagement\Resources\Job;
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

        // Makes Nova tool assets tenant-agnostic.
        Route::pushMiddlewareToGroup('nova:asset', 'universal');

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
                MenuSection::resource(TenantLender::class)->icon('currency-dollar'),

                MenuSection::make('Bank Statements', [
                    MenuItem::resource(BankStatementRequest::class),
                    MenuItem::resource(BankStatementCallback::class),
                ]),

                MenuSection::make('Referral Hubs', [
                    MenuItem::resource(ReferralHub::class)->name('Hubs'),
                    MenuItem::resource(ReferralHubAgreementTerms::class)->name('Agreement Terms'),
                    MenuItem::resource(ReferralHubAgreement::class)->name('Agreements'),
                ]),

                MenuSection::make('Content', [
                    MenuItem::resource(Formula::class)->name('Formulas'),
                ])->icon('book-open'),

                MenuSection::make('Introducers', [
                    MenuItem::resource(IntroducerGroup::class)->name('Groups'),
                    MenuItem::resource(IntroducerUser::class)->name('Users'),
                ])->icon('switch-horizontal'),

                MenuSection::make('Passport', [
                    MenuItem::resource(Client::class),
                ])->icon('finger-print'),

                MenuSection::make('Insights', [
                    MenuItem::resource(InsightsInteractionPrompt::class)->name('Prompts'),
                ])->icon('light-bulb'),
            ];

            $base = [
                MenuSection::make('Lender Rates', $this->quoteLenderMenuItems())
                    ->icon('cash')
                    ->collapsedByDefault(),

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
    public function register(): void
    {
        parent::register();
    }

    /**
     * Register the Nova routes.
     */
    protected function routes(): void
    {
        Nova::routes()
            ->withAuthenticationRoutes([
                ResolvePlatformContext::class,
                InitializeTenancyByPlatformContextOrDomain::class,
                RedirectTenantNovaLoginToAppLogin::class,
                PreventAccessFromTenantDomains::class,
                'universal',
                'web',
                'nova',
            ])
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
            return tenancy()->initialized || Context::has('platform')
                ? $user->hasRole('admin')
                : true;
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

        Nova::resourcesIn(app_path('Quotes/Nova/Resources/Rates'));
        Nova::resourcesIn(app_path('Nova/Resources/Passport'));

        Nova::resources([
            User::class,
        ]);
    }

    /**
     * @return \Laravel\Nova\Menu\MenuItem[]
     */
    private function quoteLenderMenuItems(): array
    {
        if (! Auth::user()?->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return [];
        }

        return [
            MenuItem::resource(Rates\AfsBaseRate::class)->name('AFS'),
            MenuItem::resource(Rates\AlexBankBaseRate::class)->name('Alex Bank'),
            MenuItem::resource(Rates\AmmfBaseRate::class)->name('AMMF'),
            MenuItem::resource(Rates\AngleBaseRate::class)->name('Angle'),
            MenuItem::resource(Rates\AnzEdgeBaseRate::class)->name('ANZ Edge'),
            MenuItem::resource(Rates\AnzOtherWheelsBaseRate::class)->name('ANZ Other Wheels'),
            MenuItem::resource(Rates\AutopayBaseRate::class)->name('Autopay'),
            MenuItem::resource(Rates\AzoraBaseRate::class)->name('Azora'),
            MenuItem::resource(Rates\BrandedCommercialBaseRate::class)->name('Branded Commercial'),
            MenuItem::resource(Rates\BrandedConsumerBaseRate::class)->name('Branded Consumer'),
            MenuItem::resource(Rates\CapitalBaseRate::class)->name('Capital'),
            MenuItem::resource(Rates\FinanceOneBaseRate::class)->name('Finance One Commercial'),
            MenuItem::resource(Rates\FirstMacBaseRate::class)->name('First Mac'),
            MenuItem::resource(Rates\FlexiCommercialBaseRate::class)->name('Flexi Commercial'),
            MenuItem::resource(Rates\DynamoneyBaseRate::class)->name('Dynamoney'),
            MenuItem::resource(Rates\LatitudeApr::class)->name('Latitude (APR)'),
            MenuItem::resource(Rates\LatitudeBaseRate::class)->name('Latitude (Base Rate)'),
            MenuItem::resource(Rates\LibertyBaseRate::class)->name('Liberty'),
            MenuItem::resource(Rates\LibertyCommercialBaseRate::class)->name('Liberty Commercial'),
            MenuItem::resource(Rates\MetroBaseRate::class)->name('Metro'),
            MenuItem::resource(Rates\MetroConsumerBaseRate::class)->name('Metro Consumer'),
            MenuItem::resource(Rates\MorrisBaseRate::class)->name('Morris'),
            MenuItem::resource(Rates\NowFinanceBaseRate::class)->name('Now Finance'),
            MenuItem::resource(Rates\PepperBaseRate::class)->name('Pepper'),
            MenuItem::resource(Rates\PepperConsumerBaseRate::class)->name('Pepper Consumer'),
            MenuItem::resource(Rates\PlentiBaseRate::class)->name('Plenti'),
            MenuItem::resource(Rates\PlentiAutoMortgageBaseRate::class)->name('Plenti Auto Mortgage'),
            MenuItem::resource(Rates\ResimacBaseRate::class)->name('Resimac'),
            MenuItem::resource(Rates\SelfcoBaseRate::class)->name('Selfco Leasing'),
            MenuItem::resource(Rates\WestpacBaseRate::class)->name('Westpac'),
            MenuItem::resource(Rates\WisrAutoBaseRate::class)->name('Wisr Auto'),
            MenuItem::resource(Rates\WisrPlBaseRate::class)->name('Wisr PL'),
        ];
    }
}
