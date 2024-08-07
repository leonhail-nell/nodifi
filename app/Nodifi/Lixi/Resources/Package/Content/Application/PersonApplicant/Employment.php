<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use Illuminate\Support\Collection;

class Employment extends LixiDataTransferObject
{
    use Sequenced;

    public ?ForeignEmployed $foreignEmployed;

    public ?NotEmployed $notEmployed;

    public ?PAYG $PAYG;

    public ?SelfEmployed $selfEmployed;

    public function toNodifi(): array
    {
        return collect()
            ->when($this->PAYG, fn (Collection $c) => $c->push($this->PAYG->toNodifi()))
            ->when($this->selfEmployed, fn (Collection $c) => $c->merge($this->selfEmployed->toNodifi()))
            ->when($this->notEmployed, fn (Collection $c) => $c->push($this->notEmployed->toNodifi()))
            ->toArray();
    }
}
