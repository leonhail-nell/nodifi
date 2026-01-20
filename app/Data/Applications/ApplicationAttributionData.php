<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Carbon\CarbonImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationAttributionData extends Data
{
    public function __construct(
        // UTM Fields
        public ?string $utmSource = null,
        public ?string $utmMedium = null,
        public ?string $utmCampaign = null,
        public ?string $utmTerm = null,
        public ?string $utmContent = null,
        // Click ID Fields
        public ?string $clickIdType = null,
        public ?string $clickIdValue = null,
        // Metadata
        public ?CarbonImmutable $createdAt = null,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $lead = $application->lead;

        return new self(
            utmSource: $lead?->utm_source,
            utmMedium: $lead?->utm_medium,
            utmCampaign: $lead?->utm_campaign,
            utmTerm: $lead?->utm_term,
            utmContent: $lead?->utm_content,
            clickIdType: self::resolveClickIdType($lead),
            clickIdValue: self::resolveClickIdValue($lead),
            createdAt: $application->created_at?->toImmutable(),
        );
    }

    private static function resolveClickIdType(?Lead $lead): ?string
    {
        if (! $lead) {
            return null;
        }

        return match (true) {
            filled($lead->gclid) => 'Google',
            filled($lead->fbclid) => 'Facebook',
            filled($lead->msclkid) => 'Microsoft Ads',
            filled($lead->li_fat_id) => 'LinkedIn',
            default => null,
        };
    }

    private static function resolveClickIdValue(?Lead $lead): ?string
    {
        if (! $lead) {
            return null;
        }

        return match (true) {
            filled($lead->gclid) => $lead->gclid,
            filled($lead->fbclid) => $lead->fbclid,
            filled($lead->msclkid) => $lead->msclkid,
            filled($lead->li_fat_id) => $lead->li_fat_id,
            default => null,
        };
    }

    public function getClickIdTypeCode(): ?string
    {
        return match ($this->clickIdType) {
            'Google' => 'GCLID',
            'Facebook' => 'FBCLID',
            'Microsoft Ads' => 'MSCLKID',
            'LinkedIn' => 'LI_Fat_ID',
            default => null,
        };
    }
}
