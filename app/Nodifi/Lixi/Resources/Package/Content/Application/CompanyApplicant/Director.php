<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Director extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?CarbonInterface $appointmentDate;

    public ?string $x_Director;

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
            'x_Director',
        ];
    }
}
