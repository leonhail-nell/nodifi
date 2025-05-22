<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\FinancialLog;
use App\Models\Application\Note;
use App\Webhooks\Enums\ReferralResource;
use App\Webhooks\Enums\ReferralType;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\URL;
use Ramsey\Uuid\UuidInterface;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

#[MapName(SnakeCaseMapper::class)]
final class ReferralChanged extends Data
{
    private function __construct(
        public string $id,
        public ReferralResource $resource,
        public ReferralType $type,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public CarbonInterface $createdAt,
        public array $data,
    ) {}

    public static function referralUpdated(UuidInterface $uuid, Application $application): self
    {
        return new self(
            id: $uuid->toString(),
            resource: ReferralResource::Referral,
            type: ReferralType::Updated,
            createdAt: Date::now(),
            data: [
                'id' => $application->guid,
                'url' => self::forceAppSubdomain(
                    route('client.referrals.get', ['referral' => $application->guid]),
                ),
            ]
        );
    }

    public static function noteCreated(UuidInterface $uuid, Note $note): self
    {
        return new self(
            id: $uuid->toString(),
            resource: ReferralResource::Note,
            type: ReferralType::Created,
            createdAt: Date::now(),
            data: [
                'id' => $note->id,
                'referral_id' => $note->application->guid,
                'url' => self::forceAppSubdomain(
                    route('client.referrals.notes.show', [
                        'referral' => $note->application->guid,
                        'brokerNote' => $note->id,
                    ]),
                ),
            ]
        );
    }

    public static function financialLogCreated(
        UuidInterface $uuid,
        FinancialLog $financialLog,
        string $nodifiCrmFinanceLogId,
        string $nodifiCrmOpportunityId,
    ): self {
        return new self(
            id: $uuid->toString(),
            resource: ReferralResource::FinancialLog,
            type: ReferralType::Created,
            createdAt: Date::now(),
            data: [
                'id' => $financialLog->id,
                'nodificrm_finance_log_id' => $nodifiCrmFinanceLogId,
                'nodificrm_opportunity_id' => $nodifiCrmOpportunityId,
            ]
        );
    }

    public static function financialLogUpdated(
        UuidInterface $uuid,
        FinancialLog $financialLog,
        string $nodifiCrmFinanceLogId,
        string $nodifiCrmOpportunityId,
    ): self {
        return new self(
            id: $uuid->toString(),
            resource: ReferralResource::FinancialLog,
            type: ReferralType::Updated,
            createdAt: Date::now(),
            data: [
                'id' => $financialLog->id,
                'nodificrm_finance_log_id' => $nodifiCrmFinanceLogId,
                'nodificrm_opportunity_id' => $nodifiCrmOpportunityId,
            ]
        );
    }

    private static function forceAppSubdomain(string $url): string
    {
        if (str_contains($url, URL::formatScheme().'app.')) {
            return $url;
        }

        return str_replace(
            URL::formatScheme(),
            URL::formatScheme().'app.',
            $url,
        );
    }
}
