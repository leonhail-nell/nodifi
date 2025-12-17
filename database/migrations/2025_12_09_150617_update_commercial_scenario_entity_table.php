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
            $table->unsignedBigInteger('business_id')
                ->nullable()
                ->default(null)
                ->change();

            $table->unsignedBigInteger('person_id')
                ->nullable()
                ->after('business_id')
                ->default(null);

            $table
                ->foreign('person_id')
                ->references('id')
                ->on('people')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(['commercial_scenario_id', 'person_id'], 'commercial_scenario_entity_person_unique');
        });
    }
};
