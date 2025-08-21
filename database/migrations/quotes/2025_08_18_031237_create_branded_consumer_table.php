<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('branded_consumer_base_rates', function (Blueprint $table) {
            $table->id();
            $table->string('category_type')->nullable()->default(null);
            $table->string('asset_condition');
            $table->string('equifax_score_range');
            $table->decimal('rate', 4, 2);
        });
    }
};
