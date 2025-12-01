<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('related_contacts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('application_id');
            $table->unsignedBigInteger('individual_id')->nullable();
            $table->unsignedBigInteger('organisation_id')->nullable();
            $table->jsonb('roles')->default(new Expression('(JSON_ARRAY())'));
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('application_id')
                ->references('id')
                ->on('applications')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('organisation_id')
                ->references('id')
                ->on('organisations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
