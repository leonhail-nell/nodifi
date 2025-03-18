<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Data\Income as Data;
use App\MyCRM\Requests\Income as Requests;
use App\MyCRM\Resource;

class IncomeResource extends Resource
{
    public function create(Data\IncomeData $data): Data\IncomeCreatedData
    {
        return Data\IncomeCreatedData::fromResponse(
            $this->send(new Requests\CreateIncomeRequest($data))
        );
    }

    public function update(int $incomeId, Data\IncomeData $data): Data\IncomeUpdatedData
    {
        return Data\IncomeUpdatedData::fromResponse(
            $this->send(new Requests\UpdateIncomeRequest($incomeId, $data))
        );
    }
}
