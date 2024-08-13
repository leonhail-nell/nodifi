<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lenders', function (Blueprint $table) {
            $table->unsignedInteger('supported_loans')->nullable()->default(null)->after('logo');
        });

        Schema::table('connector_types', function (Blueprint $table) {
            $table->unsignedInteger('supported_loans')->nullable()->default(null)->after('lender_submission_flow_slug');
        });
    }
};
