<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\IdentityCheckMethod;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class IdentityCheck extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $dataSource;

    public ?CarbonInterface $date;

    public ?IdentityCheckMethod $method;

    public ?YesNo $politicallyExposedPerson;

    public ?string $referenceNumber;

    public ?string $result;

    public ?YesNo $sanctionedPerson;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'method' => IdentityCheckMethod::tryFrom(data_get($parameters, 'method')),
            'politicallyExposedPerson' => YesNo::tryFrom(data_get($parameters, 'politicallyExposedPerson')),
            'sanctionedPerson' => YesNo::tryFrom(data_get($parameters, 'sanctionedPerson')),
        ]));
    }
}
