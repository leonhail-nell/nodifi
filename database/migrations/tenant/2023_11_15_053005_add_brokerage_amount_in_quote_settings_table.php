<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->double('brokerage_amount', 10)->nullable()->after('dealer_retail');
        });
    }
};
