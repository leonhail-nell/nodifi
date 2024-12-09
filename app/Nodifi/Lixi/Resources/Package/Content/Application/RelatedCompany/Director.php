<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Exceptions\InvalidReferenceException;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Director extends LixiDataTransferObject implements ReferencesEntity
{
    use Sequenced;

    public ?string $x_Director;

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
