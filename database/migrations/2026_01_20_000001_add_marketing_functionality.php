<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        // Add marketing consent fields to individuals
        Schema::table('individuals', function (Blueprint $table) {
            $table
                ->boolean('marketing_consent')
                ->default(false)
                ->after('archived_at');

            $table
                ->boolean('staying_in_touch')
                ->default(false)
                ->after('marketing_consent');
        });

        // Create marketing_tags table
        Schema::create('marketing_tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owning_broker_group_id');
            $table->string('name');
            $table->timestampsTz();

            $table
                ->foreign('owning_broker_group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['owning_broker_group_id', 'name']);
            $table->index('name');
        });

        // Create pivot table
        Schema::create('individual_marketing_tag', function (Blueprint $table) {
            $table->unsignedBigInteger('individual_id');
            $table->unsignedBigInteger('marketing_tag_id');
            $table->timestampsTz();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('marketing_tag_id')
                ->references('id')
                ->on('marketing_tags')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['individual_id', 'marketing_tag_id']);
        });
    }
};
