<?php

use App\Models\Application\Lender;
use Database\Seeders\Tenant\SeedActualLenderField;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeign('loans_actual_lender_foreign');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('actual_lender');
            $table
                ->foreignIdFor(Lender::class, 'actual_lender_id')
                ->nullable()
                ->default(null)
                ->after('requested_balloon')
                ->constrained(Lender::make()->getTable());
        });

        Artisan::call('db:seed', [
            '--class' => SeedActualLenderField::class,
        ]);
    }
};
