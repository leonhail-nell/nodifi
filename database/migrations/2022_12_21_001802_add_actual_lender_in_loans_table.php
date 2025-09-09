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
        Schema::table('loans', function (Blueprint $table) {
            $table->string('actual_lender')->nullable()->after('actual_total_amount_financed');

            $table->foreign('actual_lender')->references('slug')->on('lenders');
        });
    }
};
