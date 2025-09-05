<?php

declare(strict_types=1);

use Database\Seeders\Quotes\WisrAutoRatesTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('wisrauto_base_rates', function (Blueprint $table) {
            $table->dropColumn(['comprehensive', 'max_lend']);
        });

        Artisan::call('db:seed', [
            '--class' => WisrAutoRatesTableSeeder::class,
            '--force' => true,
        ]);
    }
};
