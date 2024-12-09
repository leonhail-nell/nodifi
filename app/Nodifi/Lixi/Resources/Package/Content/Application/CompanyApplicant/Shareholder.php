<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Exceptions\InvalidReferenceException;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Shareholder extends LixiDataTransferObject implements ReferencesEntity
{
    use Sequenced;

    /** @var float|int|null */
    public $percentOwned;

    public ?string $x_Shareholder;

    public function reference(): string
    {
        throw_if(blank($this->x_Shareholder), InvalidReferenceException::missingReference(static::class));

        return $this->x_Shareholder;
    }

    public function references(): array
    {
        return [
            'x_Shareholder',
        ];
    }
}
