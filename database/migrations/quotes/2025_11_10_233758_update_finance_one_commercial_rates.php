<?php

declare(strict_types=1);

use Database\Seeders\Quotes\FinanceOneCommercialBaseRatesTableSeeder;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        Artisan::call('db:seed', [
            '--class' => FinanceOneCommercialBaseRatesTableSeeder::class,
            '--force' => true,
        ]);
    }
};
