<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Enums\ClientApi\Scope;
use App\ExternalApi\Enums\ExternalApiScopes;
use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\RouteInfo;
use Str;

class SecurityOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        // Map of route patterns to required OAuth2 scopes
        // Order matters: more specific paths should come before less specific ones
        collect([
            'client/referral' => collect(['oauth2' => [Scope::SubmitReferral]]),
            'client/lixi' => collect(['oauth2' => [Scope::LoanOptionsIntegration]]),
            'client/documents/credit-guide' => collect(['oauth2' => [Scope::CreateCreditGuideAndQuote]]),
            'client/documents/privacy-disclosure' => collect(['oauth2' => [Scope::CreatePrivacyDisclosure]]),
            'client/leads' => collect(['http' => [], 'oauth2' => [Scope::SubmitLeads]]),
            'api/partners' => collect(['oauth2' => [ExternalApiScopes::PartnersCreate]]),
            'api/individuals/{individual}' => collect(['oauth2' => [ExternalApiScopes::IndividualsRead]]),
            'api/individuals' => collect(['oauth2' => [ExternalApiScopes::IndividualsCreate]]),
            'api/organisations' => collect(['oauth2' => [ExternalApiScopes::OrganisationsCreate]]),
        ])
            ->first(fn ($_, $path) => Str::of($operation->path)->contains($path))
            ?->tap(fn ($security) => $operation->addSecurity($security));
    }
}
