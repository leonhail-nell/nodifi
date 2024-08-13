<?php

namespace Tests\Feature\Postman\Application\Resources;

class Investment
{
    public int $id;

    public Address $address;

    public Asset $asset;

    public Expense $expense;

    public Income $income;

    public Liability $liability;

    public function __construct()
    {
        $this->address = new Address();
        $this->asset = new Asset();
        $this->expense = new Expense();
        $this->income = new Income();
        $this->liability = new Liability();
    }
}
