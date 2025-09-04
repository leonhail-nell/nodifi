<?php

declare(strict_types=1);

use Database\Seeders\Quotes\AutopayBaseRatesTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('autopay_base_rates', function (Blueprint $table) {
            $table->dropColumn(['loan_type']);
            $table->boolean('has_property')->after('broker_type')->default(false);
        });

        Artisan::call('db:seed', [
            '--class' => AutopayBaseRatesTableSeeder::class,
            '--force' => true,
        ]);
    }
};
