<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('calculators', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('application_id');
            $table->unsignedBigInteger('person_id')->nullable();
            $table->unsignedBigInteger('business_id')->nullable();
            $table->string('type');
            $table->json('input')->nullable();
            $table->datetimes();

            $table->foreign('application_id')->references('id')->on('applications');
            $table->foreign('person_id')->references('id')->on('people');
            $table->foreign('business_id')->references('id')->on('businesses');
        });
    }
};
