<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class Trustee extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?CarbonImmutable $appointmentDate;

    public ?string $x_Trustee;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'appointmentDate' => $this->parseDate(data_get($parameters, 'appointmentDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Trustee',
        ];
    }
}
