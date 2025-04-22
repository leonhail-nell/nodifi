<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id');
            $table->integer('period');
            $table->date('date');
            $table->decimal('payment_amount', 10, 2);
            $table->boolean('plus_regular_payment');
            $table->timestamps();
            $table->softDeletes();

            $table
                ->foreign('loan_id')
                ->references('id')
                ->on('loans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
