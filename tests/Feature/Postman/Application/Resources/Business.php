<?php

namespace Tests\Feature\Postman\Application\Resources;

use Illuminate\Support\Collection;
use Tests\Feature\Postman\Application\Contracts\Applicant;

class Business implements Applicant
{
    public int $id;

    /** @var Collection<int, Income> */
    public Collection $incomes;

    public function __construct()
    {
        $this->incomes = collect();
    }

    public function id(): int
    {
        return $this->id;
    }
}
