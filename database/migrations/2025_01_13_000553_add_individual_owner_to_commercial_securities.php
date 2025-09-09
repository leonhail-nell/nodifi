<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenario_securities', function (Blueprint $table) {
            $table
                ->unsignedBigInteger('commercial_scenario_entity_id')
                ->nullable()
                ->change();

            $table
                ->unsignedBigInteger('business_id')
                ->nullable()
                ->change();

            $table
                ->unsignedBigInteger('person_id')
                ->after('business_id')
                ->nullable();

            $table
                ->foreign('person_id')
                ->references('id')
                ->on('people')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
