<?php

declare(strict_types=1);

use Database\Seeders\Quotes\AzoraConsumerBaseRatesTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('azora_consumer_base_rates', function (Blueprint $table) {
            $table->id();
            $table->string('credit_score')->nullable()->default(null);
            $table->decimal('rate', 4, 2);
        });

        Artisan::call('db:seed', [
            '--class' => AzoraConsumerBaseRatesTableSeeder::class,
            '--force' => true,
        ]);
    }
};
