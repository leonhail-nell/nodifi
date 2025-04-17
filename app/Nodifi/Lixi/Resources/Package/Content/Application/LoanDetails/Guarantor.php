<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Exceptions\InvalidReferenceException;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Guarantor extends LixiDataTransferObject implements ReferencesEntity
{
    use Sequenced;

    public ?string $x_Guarantor;

    public function reference(): string
    {
        throw_if(blank($this->x_Guarantor), InvalidReferenceException::missingReference(static::class));

        return $this->x_Guarantor;
    }

    public function references(): array
    {
        return [
            'x_Guarantor',
        ];
    }
}
