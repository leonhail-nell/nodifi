<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('amortisation_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculator_id');
            $table->date('payment_date');
            $table->unsignedInteger('period');
            $table->double('principal')->default(0);
            $table->double('interest')->default(0);
            $table->double('remaining_principal')->default(0);
            $table->double('running_balance')->default(0);
            $table->double('amount')->default(0);
            $table->double('additional_payment_amount')->default(0);
            $table->boolean('additional_payment_includes_regular')->default(false);
            $table->timestamps();

            $table
                ->foreign('calculator_id')
                ->references('id')
                ->on('calculators')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
