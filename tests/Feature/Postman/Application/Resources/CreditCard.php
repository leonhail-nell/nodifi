<?php

namespace Tests\Feature\Postman\Application\Resources;

class CreditCard
{
    public Expense $expense;

    public Liability $liability;

    public function __construct()
    {
        $this->expense = new Expense();
        $this->liability = new Liability();
    }
}
