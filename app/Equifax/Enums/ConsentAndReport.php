<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ConsentAndReport: string
{
    case Default = 'I have obtained written consent to access this individuals credit file on their behalf';

    case ConsumerCommercial = 'Consent obtained to include consumer and commercial data';

    case CommercialConsumer = 'Consent obtained to include commercial and consumer data';

    public function toCode(PermissionType $permissionType): PermissionTypeCode
    {
        if ($permissionType === PermissionType::Commercial) {
            return match ($this) {
                self::CommercialConsumer => PermissionTypeCode::CommercialConsumer,
                default => PermissionTypeCode::Commercial
            };
        }

        return match ($this) {
            self::ConsumerCommercial => PermissionTypeCode::ConsumerCommercial,
            default => PermissionTypeCode::Consumer
        };
    }

    /**
     * @return \App\Equifax\Enums\InterfaceScoreCard[]
     */
    public function toCommercialScorecard(): array
    {
        return match ($this) {
            self::CommercialConsumer => [
                InterfaceScoreCard::Negative->value,
                InterfaceScoreCard::Veda->value,
                InterfaceScoreCard::Comprehensive->value,
            ],
            default => [
                InterfaceScoreCard::Negative->value,
                InterfaceScoreCard::Veda->value,
            ]
        };
    }

    /**
     * @return \App\Equifax\Enums\ConsentAndReport
     */
    public static function fromCollection(Collection $collection): self
    {
        return match (true) {
            in_array(self::CommercialConsumer->value, $collection['consentAndReport']) => self::CommercialConsumer,
            in_array(self::ConsumerCommercial->value, $collection['consentAndReport']) => self::ConsumerCommercial,
            default => self::Default,
        };
    }
}
