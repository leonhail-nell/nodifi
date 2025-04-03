<?php

declare(strict_types=1);

use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table
                ->string('brokerage_method')
                ->after('actual_broker_commission_inc_gst')
                ->default(FinancialMethod::Dollar->value);

            $table
                ->string('brokerage_gst_method')
                ->after('brokerage_method')
                ->default(GstMethod::IncGst->value);

            $table
                ->float('brokerage_percentage')
                ->nullable()
                ->after('brokerage_gst_method');

            $table
                ->boolean('itc_applies')
                ->after('brokerage_percentage')
                ->default(false);
        });
    }
};
