<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('bid_lenders', function (Blueprint $table) {
            $table
                ->string('payment_frequency')
                ->default(Frequency::monthly()->value)
                ->after('loan_term');

            $table
                ->integer('loan_term_months')
                ->nullable()
                ->after('payment_frequency');

            $table
                ->float('regular_repayment')
                ->nullable()
                ->after('monthly_payment');
        });

        DB::statement('UPDATE bid_lenders SET loan_term_months = loan_term');
        DB::statement('UPDATE bid_lenders SET regular_repayment = monthly_payment');
    }
};
