<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->string('lender_quote_algorithm_slug')->nullable()->after('lender_id')->index();
        });
    }
};
