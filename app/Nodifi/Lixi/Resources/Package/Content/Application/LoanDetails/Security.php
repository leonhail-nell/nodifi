<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SecurityPriority;
use App\Nodifi\Lixi\Exceptions\InvalidReferenceException;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\SecurityAgreement;

class Security extends LixiDataTransferObject implements ReferencesEntity
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $allocatedAmount;

    public ?SecurityPriority $priority;

    public ?SecurityAgreement $securityAgreement;

    public ?string $x_Security;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'priority' => SecurityPriority::tryFrom(data_get($parameters, 'priority')),
        ]));
    }

    public function reference(): string
    {
        throw_if(blank($this->x_Security), InvalidReferenceException::missingReference(static::class));

        return $this->x_Security;
    }

    public function references(): array
    {
        return [
            'x_Security',
        ];
    }
}
