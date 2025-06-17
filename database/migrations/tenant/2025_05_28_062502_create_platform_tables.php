<?php

declare(strict_types=1);

use Database\Seeders\PlatformsSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('platforms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('platform_domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_id')->references('id')->on('platforms');
            $table->foreignId('group_id')->nullable()->default(null);
            $table->string('domain')->unique();
            $table->timestamps();
        });

        Artisan::call('db:seed', [
            '--class' => PlatformsSeeder::class,
        ]);
    }
};
