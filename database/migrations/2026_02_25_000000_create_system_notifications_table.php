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
        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('severity');
            $table->jsonb('platforms')->default(new Expression('(JSON_ARRAY())'));
            $table->jsonb('crms')->default(new Expression('(JSON_ARRAY())'));
            $table->dateTimeTz('start_date');
            $table->dateTimeTz('end_date')->nullable();
            $table->timestampsTz();
        });
    }
};
