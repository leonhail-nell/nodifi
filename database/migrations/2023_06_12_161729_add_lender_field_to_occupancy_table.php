<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('occupancies', function (Blueprint $table) {
            $table->json('lender')->nullable()->default(null)->after('lender_pepper_is_mailing_residential');
        });
    }
};
