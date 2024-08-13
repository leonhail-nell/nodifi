<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lender_facets', function (Blueprint $table) {
            $table->string('name')->nullable()->after('loan_type');
        });
    }
};
