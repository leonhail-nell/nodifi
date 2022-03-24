<?php

namespace Tests\Feature\Postman\Application\Resources;

use Illuminate\Support\Collection;

class Person
{
    public int $id;

    public Address $address;

    /** @var Collection<int, Income> */
    public Collection $incomes;

    public function __construct()
    {
        $this->address = new Address;
        $this->incomes = collect();
    }
}
