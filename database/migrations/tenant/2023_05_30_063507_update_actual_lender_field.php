<?php

declare(strict_types=1);

use Database\Seeders\Tenant\SeedActualLenderField;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeign('loans_actual_lender_foreign');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('actual_lender');
            $table
                ->foreignId('actual_lender_id')
                ->nullable()
                ->default(null)
                ->after('requested_balloon')
                ->constrained('lenders');
        });

        Artisan::call('db:seed', [
            '--class' => SeedActualLenderField::class,
        ]);
    }
};
