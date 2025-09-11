<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SupportedDirectIntegrationsData extends Data
{
    public function __construct(
        public string $applicationSetup,
        /** @var \App\Enablement\DirectIntegrations\Data\Responses\SupportedLenderData[] $lenders */
        public array $supportedLenders,
    ) {}

    public static function fromApplicationAndIntegrations(
        Application $application,
        array $supportedDirectIntegrations,
    ): self {
        return new self(
            applicationSetup: Str::squish(implode(' ', [
                $application->loan->actualLender->name ?? 'Unknown Lender',
                match (true) {
                    $application->loan?->isSecured() => 'Secured',
                    $application->loan?->isUnsecured() => 'Unsecured',
                    default => '',
                },
            ])),
            supportedLenders: SupportedLenderData::fromSupportedDirectIntegrations($supportedDirectIntegrations),
        );
    }
}
