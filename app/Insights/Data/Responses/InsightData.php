<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\ForEntity;
use App\Insights\Enums\InsightType;
use App\Models\Application\Insight;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InsightData extends Data
{
    public function __construct(
        public string $id,
        public ForEntity $for,
        public string $forId,
        public DataSource $dataSource,
        public InsightType $type,
        public bool $isHidden,
        public bool $isApplied,
        /** @var array<\App\Insights\Data\Responses\InsightFieldData> */
        public array $data,
    ) {}

    public static function fromInsight(Insight $insight): self
    {
        return match ($insight->type) {
            InsightType::Account => self::fromAccountInsight($insight),
            InsightType::Address => self::fromAddressInsight($insight),
            InsightType::CreditScore => self::fromCreditScoreInsight($insight),
            InsightType::DriversLicence => self::fromDriversLicenceInsight($insight),
            InsightType::Employment => self::fromEmploymentInsight($insight),
        };
    }

    public static function fromAccountInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            for: ForEntity::fromModel($insight->for),
            forId: (string) $insight->for_id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            isApplied: $insight->is_applied,
            data: [
                new InsightFieldData(field: 'liability', value: (string) $insight->asAccount()->liability?->value),
                new InsightFieldData(field: 'financialInstitution', value: (string) $insight->asAccount()->financialInstitution?->value),
                new InsightFieldData(field: 'otherFinancialInstitution', value: $insight->asAccount()->otherFinancialInstitution),
                new InsightFieldData(field: 'amount', value: $insight->asAccount()->amount?->toDecimal()),
            ],
        );
    }

    public static function fromAddressInsight(Insight $insight): self
    {
        $streetNumber = $insight->asAddress()->unitNumber
            ? $insight->asAddress()->unitNumber . '/' . $insight->asAddress()->streetNumber
            : $insight->asAddress()->streetNumber;

        return new self(
            id: $insight->id,
            for: ForEntity::fromModel($insight->for),
            forId: (string) $insight->for_id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            isApplied: $insight->is_applied,
            data: [
                new InsightFieldData(field: 'streetNumber', value: $streetNumber),
                new InsightFieldData(field: 'streetName', value: $insight->asAddress()->streetName),
                new InsightFieldData(field: 'streetType', value: $insight->asAddress()->streetType),
                new InsightFieldData(field: 'suburb', value: $insight->asAddress()->suburb),
                new InsightFieldData(field: 'state', value: (string) $insight->asAddress()->state?->value),
                new InsightFieldData(field: 'postcode', value: $insight->asAddress()->postcode),
                new InsightFieldData(field: 'firstReportedAt', value: $insight->asAddress()->firstReportedAt?->format('Y-m-d')),
                new InsightFieldData(field: 'lastReportedAt', value: $insight->asAddress()->lastReportedAt?->format('Y-m-d')),
            ]
        );
    }

    public static function fromCreditScoreInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            for: ForEntity::fromModel($insight->for),
            forId: (string) $insight->for_id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            isApplied: $insight->is_applied,
            data: [
                new InsightFieldData(field: 'type', value: $insight->asCreditScore()->type->value),
                new InsightFieldData(field: 'score', value: (string) $insight->asCreditScore()->score),
            ]
        );
    }

    public static function fromDriversLicenceInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            for: ForEntity::fromModel($insight->for),
            forId: (string) $insight->for_id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            isApplied: $insight->is_applied,
            data: [
                new InsightFieldData(field: 'licenceNumber', value: $insight->asDriversLicence()->number),
                new InsightFieldData(field: 'state', value: (string) $insight->asDriversLicence()->state?->value),
                new InsightFieldData(field: 'cardNumber', value: $insight->asDriversLicence()->cardNumber),
                new InsightFieldData(field: 'expiryDate', value: $insight->asDriversLicence()->dateOfExpiry?->format('Y-m-d')),
            ],
        );
    }

    public static function fromEmploymentInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            for: ForEntity::fromModel($insight->for),
            forId: (string) $insight->for_id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            isApplied: $insight->is_applied,
            data: [
                new InsightFieldData(field: 'name', value: $insight->asEmployment()->name),
                new InsightFieldData(field: 'occupation', value: $insight->asEmployment()->occupation),
                new InsightFieldData(field: 'status', value: $insight->asEmployment()->status?->value),
                new InsightFieldData(field: 'firstReportedAt', value: $insight->asEmployment()->firstReportedAt?->format('Y-m-d')),
                new InsightFieldData(field: 'lastReportedAt', value: $insight->asEmployment()->lastReportedAt?->format('Y-m-d')),
            ],
        );
    }
}
