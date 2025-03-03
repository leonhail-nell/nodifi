<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::rename('rate_setter_base_rates', 'plenti_base_rates');
    }
};
