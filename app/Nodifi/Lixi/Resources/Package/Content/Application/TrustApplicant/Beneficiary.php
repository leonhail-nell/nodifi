<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Exceptions\InvalidReferenceException;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Beneficiary extends LixiDataTransferObject implements ReferencesEntity
{
    use Sequenced;

    /** @var float|int|null */
    public $percentage;

    public ?string $x_Beneficiary;

    public function reference(): string
    {
        throw_if(blank($this->x_Beneficiary), InvalidReferenceException::missingReference(static::class));

        return $this->x_Beneficiary;
    }

    public function references(): array
    {
        return [
            'x_Beneficiary',
        ];
    }
}
