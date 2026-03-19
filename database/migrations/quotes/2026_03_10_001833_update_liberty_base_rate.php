<?php

declare(strict_types=1);

use Database\Seeders\Quotes\LibertyVariablesTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('liberty_base_rates', function (Blueprint $table) {
            $table->boolean('asset_broker')->after('category')->default(false);
            $table->string('asset_type')->nullable()->after('category')->default(null);
        });

        Artisan::call('db:seed', [
            '--class' => LibertyVariablesTableSeeder::class,
            '--force' => true,
        ]);
    }
};
