<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Exceptions\InvalidReferenceException;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Director extends LixiDataTransferObject implements ReferencesEntity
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

    public function reference(): string
    {
        throw_if(blank($this->x_Director), InvalidReferenceException::missingReference(static::class));

        return $this->x_Director;
    }

    public function references(): array
    {
        return [
            'x_Director',
        ];
    }
}
