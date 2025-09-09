<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('insights', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('application_id');
            $table->string('data_source');
            $table->string('type');
            $table->boolean('is_hidden')->default(false);
            $table->jsonb('data');
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('application_id', 'insights_to_application')
                ->references('id')
                ->on('applications')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
