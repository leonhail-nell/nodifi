<?php

namespace Tests\Feature\Postman\Application\Resources;

class Person
{
    public int $id;

    public Address $address;

    public Income $income;

    public function __construct()
    {
        $this->address = new Address;
        $this->income = new Income;
    }
}
