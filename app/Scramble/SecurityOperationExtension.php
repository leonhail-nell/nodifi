<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Enums\ClientApi\Scope;
use App\ExternalApi\Enums\PartnerScopes;
use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\SecurityRequirement;
use Dedoc\Scramble\Support\RouteInfo;
use Str;

class SecurityOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        collect([
            'client/referral' => collect(['oauth2' => [Scope::SubmitReferral->value]]),
            'client/lixi' => collect(['oauth2' => [Scope::LoanOptionsIntegration->value, Scope::Lixi->value]]),
            'client/documents/credit-guide' => collect(['oauth2' => [Scope::CreateCreditGuideAndQuote->value]]),
            'client/documents/privacy-disclosure' => collect(['oauth2' => [Scope::CreatePrivacyDisclosure->value]]),
            'client/leads' => collect(['http' => [], 'oauth2' => [Scope::SubmitLeads->value]]),
            'api/partners' => collect(['oauth2' => [PartnerScopes::Create->value]]),
        ])->first(
            fn ($value, $path) => Str::of($operation->path)->contains($path)
        )?->tap(fn ($security) => [
            $operation->security = [],
            $operation->addSecurity(new SecurityRequirement($security->toArray())),
        ]);
    }
}
