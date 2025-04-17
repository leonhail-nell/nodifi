<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class CreditReport extends LixiDataTransferObject
{
    use ParsesDates;

    public ?string $ASICExtractComments;

    public ?CarbonInterface $ASICExtractDate;

    public ?YesNo $isRegisteredBusiness;

    public ?int $numberOfASICPublishedNotices;

    public ?int $numberOfCreditEnquiries;

    public ?int $numberOfCriticalASICDocuments;

    public ?int $numberOfCrossDirectorships;

    public ?int $numberOfMercantileEnquiries;

    public ?int $riskScore;

    public ?string $source;

    public ?int $totalEnquiries;

    public ?string $x_Party;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ASICExtractDate' => $this->parseDate(data_get($parameters, 'ASICExtractDate')),
            'isRegisteredBusiness' => YesNo::tryFrom(data_get($parameters, 'isRegisteredBusiness')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            $this->resolveNodifiField() => $this->riskScore,
        ];
    }

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }

    private function resolveNodifiField(): string
    {
        return match ($this->source) {
            'Equifax Comprehensive Score' => 'comprehensive_credit_score',
            'Equifax One Score' => 'one_score',
            'Equifax Veda Score' => 'one_to_one_score',
            default => 'comprehensive_credit_score',
        };
    }
}
