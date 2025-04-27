<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('autopay_base_rates', function (Blueprint $table) {
            $table->string('broker_type')->nullable()->default(null)->after('loan_type');
        });
    }
};
