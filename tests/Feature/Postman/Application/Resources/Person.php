<?php

namespace Tests\Feature\Postman\Application\Resources;

use Illuminate\Support\Collection;
use Tests\Feature\Postman\Application\Contracts\Applicant;

class Person implements Applicant
{
    public int $id;

    public Address $address;

    /** @var Collection<int, Income> */
    public Collection $incomes;

    public function __construct()
    {
        $this->address = new Address();
        $this->incomes = collect();
    }

    public function id(): int
    {
        return $this->id;
    }
}
