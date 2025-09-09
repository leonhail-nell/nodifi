<?php

declare(strict_types=1);

use App\Enums\CommercialLending\DebtServicingMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenarios', function (Blueprint $table) {
            $table
                ->string('debt_servicing_method')
                ->default(DebtServicingMethod::SelectBusinesses->value)
                ->after('recommendations');
        });

        Schema::create('business_commercial_scenario', function (Blueprint $table) {
            $table->unsignedBigInteger('commercial_scenario_id');
            $table->unsignedBigInteger('business_id');

            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('commercial_scenario_id')->references('id')->on('commercial_scenarios')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unique(['commercial_scenario_id', 'business_id'], 'commercial_scenario_business_unique_constraint');
        });
    }
};
