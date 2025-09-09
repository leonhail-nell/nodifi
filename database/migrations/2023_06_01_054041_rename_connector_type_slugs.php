<?php

use Database\Seeders\Tenant\ConnectorTypeRenameSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class() extends Migration
{
    public function up(): void
    {
        Artisan::call('db:seed', [
            '--class' => ConnectorTypeRenameSeeder::class,
            '--force' => true,
        ]);
    }
};
