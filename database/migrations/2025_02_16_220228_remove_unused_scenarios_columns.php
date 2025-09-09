<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenario_facilities', function (Blueprint $table) {
            $table->dropColumn('existing_loan_amount');
            $table->dropColumn('proposed_loan_amount');
            $table->dropColumn('existing_loan_repayment');
            $table->dropColumn('proposed_loan_repayment');
        });

        Schema::table('commercial_scenario_securities', function (Blueprint $table) {
            $table->dropForeign('commercial_scenario_securities_person_id_foreign');
            $table->dropForeign('commercial_scenario_securities_business_id_foreign');
            $table->dropForeign('securities_entity');
            $table->dropIndex('commercial_scenario_securities_person_id_foreign');
            $table->dropIndex('commercial_scenario_securities_business_id_foreign');
            $table->dropIndex('securities_entity');

            $table->dropColumn('person_id');
            $table->dropColumn('business_id');
            $table->dropColumn('commercial_scenario_entity_id');
        });

        Schema::table('commercial_scenario_entities', function (Blueprint $table) {
            $table->dropColumn('facilities');
            $table->dropColumn('securities');
        });
    }
};
