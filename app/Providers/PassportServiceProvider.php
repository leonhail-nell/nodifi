<?php

declare(strict_types=1);

namespace App\Providers;

use App\Auth\MyCrmGuard;
use App\Enums\ClientApi\Scope;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\Models\Passport\Client;
use App\Models\Passport\Token;
use App\Observers\TokenObserver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class PassportServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Observe token creation to add two factor authentication checks.
        Token::observe(TokenObserver::class);

        Passport::useTokenModel(Token::class);
        Passport::useClientModel(Client::class);

        // Laravel Passport
        Passport::loadKeysFrom(storage_path('/'));

        // expiry
        Passport::tokensExpireIn(Date::now()->addMinutes((int) config('passport.token_expires_in')));
        Passport::personalAccessTokensExpireIn(Date::now()->addMinutes((int) config('passport.personal_access_token_expires_in')));

        // Disabled by default in Passport 12.x, but we're still using it for the foreseeable future.
        Passport::enablePasswordGrant();

        $this->registerScopes();

        Auth::extend('mycrm', fn () => new MyCrmGuard(request()->bearerToken() ?? ''));

        Passport::ignoreRoutes();
    }

    private function registerScopes()
    {
        Passport::tokensCan([
            Scope::CreateCreditGuideAndQuote->value => 'Create credit guide and quote documents.',
            Scope::CreatePrivacyDisclosure->value => 'Create privacy disclosure documents.',
            Scope::LoanOptionsIntegration->value => 'API integration for loanoptions.ai.',
            Scope::Lixi->value => 'Submit applications as Lixi.',
            Scope::ReadTeamMembers->value => 'Read broker team members in a group.',
            Scope::SubmitLeads->value => 'Submit application Lead records.',
            Scope::SubmitReferral->value => 'Submit a referral through the Asset Finance Exchange.',
            Scope::WebhookSubscription->value => 'Manage webhooks',

            ExternalApiScopes::ApplicationsRead->value => 'Show application records.',
            ExternalApiScopes::IndividualsCreate->value => 'Create individual records.',
            ExternalApiScopes::IndividualsRead->value => 'Show individual records.',
            ExternalApiScopes::OrganisationsCreate->value => 'Create organisation records.',
            ExternalApiScopes::OrganisationsRead->value => 'Show organisation records.',
            ExternalApiScopes::PartnersCreate->value => 'Create partner records.',
        ]);
    }
}
