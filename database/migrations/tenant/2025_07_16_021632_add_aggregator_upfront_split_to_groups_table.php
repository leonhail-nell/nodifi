<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->integer('aggregator_upfront_split')->nullable()->after('credit_license_source');
        });

        DB::table('groups')->where('service_plan_code', 'FSST.001')->update(['aggregator_upfront_split' => 10]);
    }
};
