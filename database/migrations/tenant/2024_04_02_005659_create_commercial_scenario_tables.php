<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('commercial_scenarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('application_id');
            $table->string('name')->default('');
            $table->string('description')->default('');
            $table->text('security_comments');
            $table->text('proposed_credit_conditions');
            $table->text('proposed_pricing');
            $table->text('recommendations');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate();
        });

        Schema::create('commercial_scenario_entities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commercial_scenario_id');
            $table->unsignedBigInteger('business_id');
            $table->json('facilities')->nullable();
            $table->json('securities')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('commercial_scenario_id')->references('id')->on('commercial_scenarios')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('business_id')->references('id')->on('businesses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unique(['commercial_scenario_id', 'business_id'], 'commercial_scenario_entities_unique_constraint');
        });
    }
};
