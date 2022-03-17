<?php

namespace Tests\Feature\Postman\Application\Resources;

class CreditCard
{
    public int $id;

    public Expense $expense;

    public function __construct()
    {
        $this->expense = new Expense;
    }
}
