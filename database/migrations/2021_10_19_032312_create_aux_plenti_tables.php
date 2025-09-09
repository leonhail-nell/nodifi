<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aux_plenti_people', function (Blueprint $table) {
            $table->increments('id');
            $table->morphs('personable');
            $table->string('residency')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_plenti_incomes', function (Blueprint $table) {
            $table->increments('id');
            $table->morphs('incomeable');
            $table->string('industry')->nullable();
            $table->string('occupation')->nullable();
            $table->timestamps();
        });

        Schema::create('aux_plenti_loans', function (Blueprint $table) {
            $table->increments('id');
            $table->morphs('loanable');
            $table->text('customer_reason')->nullable();
            $table->text('customer_reason_explanation')->nullable();
            $table->text('customer_paid_method_when_loan_due')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('aux_plenti_people');
        Schema::drop('aux_plenti_incomes');
        Schema::drop('aux_plenti_loans');
    }
};
