<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->double('structured_payment_amount')->after('actual_total_amount_financed')->nullable()->default(null);
            $table->unsignedTinyInteger('structured_payment_month')->nullable()->default(null)->after('structured_payment_amount');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->string('previous_abn', 30)->nullable()->default(null)->after('abn_number');
            $table->string('previous_acn', 30)->nullable()->default(null)->after('acn_number');
        });
    }
};
