<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table
                ->boolean('is_gst_exempt')
                ->default(false)
                ->after('actual_lender_quote_algorithm_slug');

            $table
                ->decimal('gst_free_amount', 10, 2)
                ->default(0)
                ->after('is_gst_exempt');

            $table
                ->boolean('is_car_loan')
                ->default(false)
                ->after('gst_free_amount');

            $table
                ->boolean('lct_applies')
                ->default(false)
                ->after('is_car_loan');

            $table
                ->boolean('is_fuel_efficient')
                ->default(false)
                ->after('lct_applies');
        });
    }
};
