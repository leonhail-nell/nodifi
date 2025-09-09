<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('commercial_scenario_securities_owners_businesses', function (Blueprint $table) {
            $table->unsignedBigInteger('commercial_scenario_security_id');
            $table->unsignedBigInteger('business_id');

            $table
                ->foreign('commercial_scenario_security_id', 'businesses_foreign_key_to_scenario')
                ->references('id')
                ->on('commercial_scenario_securities')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('business_id', 'foreign_key_to_business')
                ->references('id')
                ->on('businesses')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('commercial_scenario_securities_owners_people', function (Blueprint $table) {
            $table->unsignedBigInteger('commercial_scenario_security_id');
            $table->unsignedBigInteger('person_id');

            $table
                ->foreign('commercial_scenario_security_id', 'people_foreign_key_to_scenario')
                ->references('id')
                ->on('commercial_scenario_securities')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('person_id', 'foreign_key_to_people')
                ->references('id')
                ->on('people')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
