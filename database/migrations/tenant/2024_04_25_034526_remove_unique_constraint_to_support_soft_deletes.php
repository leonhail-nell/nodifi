<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenario_entities', function (Blueprint $table) {
            $table->dropForeign('commercial_scenario_entities_commercial_scenario_id_foreign');
            $table->dropForeign('commercial_scenario_entities_business_id_foreign');
            $table->dropIndex('commercial_scenario_entities_unique_constraint');

            $table->foreign('commercial_scenario_id')->references('id')->on('commercial_scenarios')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }
};
