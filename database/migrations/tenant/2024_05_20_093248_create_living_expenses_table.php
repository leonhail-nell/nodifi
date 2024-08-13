<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('living_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('expense_id');
            $table->string('type');
            $table->double('amount');
            $table->string('frequency');
            $table->datetimes();
            $table->softDeletesDatetime();

            $table->foreign('expense_id')->references('id')->on('expenses');
        });
    }
};
