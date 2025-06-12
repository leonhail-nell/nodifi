<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('azora_base_rates', function (Blueprint $table) {
            $table->id();
            $table->string('asset_type')->nullable()->default(null);
            $table->string('residence_type')->nullable()->default(null);
            $table->string('age_range')->nullable()->default(null);
            $table->decimal('rate', 4, 2);
        });
    }
};
