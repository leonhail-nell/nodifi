<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::table('quote_lenders', function (Blueprint $table) {
            $table->string('sf_lender_name')->nullable();
        });
    }
};
