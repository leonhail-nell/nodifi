<?php

declare(strict_types=1);

use Database\Seeders\Quotes\AngleBaseRatesTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class() extends Migration
{
    public function up(): void
    {
        Artisan::call('db:seed', [
            '--class' => AngleBaseRatesTableSeeder::class,
            '--force' => true,
        ]);
    }
};
