<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('branded_commercial_base_rates', function (Blueprint $table) {
            $table->id();
            $table->string('category_type')->nullable()->default(null);
            $table->string('age_range');
            $table->decimal('rate', 4, 2);
        });

        Schema::create('branded_commercial_allowable_residuals', function (Blueprint $table) {
            $table->id();
            $table->string('years');
            $table->unsignedTinyInteger('term');
            $table->decimal('rate', 4, 2);
        });
    }
};
