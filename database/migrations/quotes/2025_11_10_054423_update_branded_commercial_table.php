<?php

declare(strict_types=1);

use Database\Seeders\Quotes\BrandedCommercialBaseRateTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('branded_commercial_base_rates', function (Blueprint $table) {
            $table->string('age_range')->nullable()->change();
            $table->string('equifax_score_range')->after('age_range')->default(false);
        });

        Artisan::call('db:seed', [
            '--class' => BrandedCommercialBaseRateTableSeeder::class,
            '--force' => true,
        ]);
    }
};
