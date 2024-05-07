<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\BankruptcyClaimed;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\CreditStatus;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CreditInformationData extends Data
{
    public function __construct(
        public string $comprehensiveCreditScore,
        public string $oneScore,
        public string $oneToOneScore,
        public string $negativeDataScore,
        public ?CreditStatus $creditDefaults,
        public ?BankruptcyClaimed $bankruptcyClaimed,
        public bool $bankruptcyPart9,
        public ?DateTimeImmutable $bankruptcyDeclaredDate,
        public ?DateTimeImmutable $bankruptcyDischargedDate,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            comprehensiveCreditScore: (string) $person->comprehensive_credit_score,
            oneScore: (string) $person->one_score,
            oneToOneScore: (string) $person->one_to_one_score,
            negativeDataScore: (string) $person->negative_data_score,
            creditDefaults: CreditStatus::whenFilled($person->credit_status),
            bankruptcyClaimed: $person->bankruptcy_claimed,
            bankruptcyPart9: $person->bankruptcy_is_part_9,
            bankruptcyDeclaredDate: $person->bankruptcy_declared_date,
            bankruptcyDischargedDate: $person->bankruptcy_discharge_date
        );
    }
}
