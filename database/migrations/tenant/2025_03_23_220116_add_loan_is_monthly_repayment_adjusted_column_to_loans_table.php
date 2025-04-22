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
                ->decimal('regular_repayment', 10, 2)
                ->default(0)
                ->after('actual_monthly_payments');

            $table
                ->boolean('is_regular_repayment_adjusted')
                ->default(false)
                ->after('regular_repayment');
        });
    }
};
