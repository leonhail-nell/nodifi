<?php

declare(strict_types=1);

namespace App\BankStatements\Data\Responses;

use App\BankStatements\Data\ExistingRequestData;
use App\BankStatements\Enums\StatementPeriod;
use App\Data\Data;
use App\Documents\Concerns\RendersImages;
use App\Models\Application\BankStatementRequest;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ClientExperienceData extends Data
{
    use RendersImages;

    public function __construct(
        public string $multibankIframeUrl,
        public string $centrelinkIframeUrl,
        public string $brandColour,
        public string $brandLogo,
        public string $brokerName,
        public string $brokerEmail,
        public string $brokerPhone,
        public string $groupName,
        public ExistingRequestData $existingRequest,
    ) {}

    public static function fromBankStatementRequest(BankStatementRequest $request): self
    {
        $broker = $request->application?->owner;

        $group = $request->application?->group;

        $multibankIframeUrl = vsprintf('%s%s-%s', [
            config('services.bank_statements.multibank.iframe_url'),
            match ($request->statement_period) {
                StatementPeriod::NinetyDays => config('services.bank_statements.multibank.referral_code_90_days'),
                StatementPeriod::OneHundredAndEightyDays => config('services.bank_statements.multibank.referral_code_180_days'),
                StatementPeriod::ThreeHundredAndSixtyFiveDays => config('services.bank_statements.multibank.referral_code_365_days'),
            },
            $request->external_reference,
        ]);

        $centrelinkIframeUrl = vsprintf('%s%s-%s', [
            config('services.bank_statements.centrelink.iframe_url'),
            config('services.bank_statements.centrelink.referral_code'),
            $request->external_reference,
        ]);

        return new self(
            multibankIframeUrl: $multibankIframeUrl,
            centrelinkIframeUrl: $centrelinkIframeUrl,
            brandColour: $group->settings->theme->primaryColour ?? config('platforms.nodifi.tertiary_colour'),
            brandLogo: self::groupDocumentLogoUrl($group),
            brokerName: $broker->name ?? '',
            brokerEmail: $broker->email ?? '',
            brokerPhone: AustralianPhoneNumber::format($broker->phone ?? ''),
            groupName: $group->name ?? '',
            existingRequest: ExistingRequestData::fromBankStatementRequest($request),
        );
    }
}
