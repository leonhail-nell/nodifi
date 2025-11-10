<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('individuals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owning_broker_group_id');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('preferred_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('owning_broker_group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['owning_broker_group_id', 'email']);
        });

        Schema::create('organisations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owning_broker_group_id');
            $table->string('kind_id');
            $table->string('legal_name')->nullable();
            $table->string('business_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('abn')->nullable();
            $table->string('acn')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('owning_broker_group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('kind_id')
                ->references('id')
                ->on('kinds')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['owning_broker_group_id', 'legal_name']);
            $table->unique(['owning_broker_group_id', 'phone']);
            $table->unique(['owning_broker_group_id', 'abn']);
        });

        Schema::create('collections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owning_broker_group_id');
            $table->string('name');
            $table->text('summary')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('owning_broker_group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('collection_individuals', function (Blueprint $table) {
            $table->unsignedBigInteger('collection_id');
            $table->unsignedBigInteger('individual_id');
            $table->timestampsTz();

            $table
                ->foreign('collection_id')
                ->references('id')
                ->on('collections')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('people', function (Blueprint $table) {
            $table->unsignedBigInteger('individual_id')->after('id')->nullable();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->unsignedBigInteger('organisation_id')->after('id')->nullable();

            $table
                ->foreign('organisation_id')
                ->references('id')
                ->on('organisations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('individual_id')->after('default_group_id')->nullable();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
