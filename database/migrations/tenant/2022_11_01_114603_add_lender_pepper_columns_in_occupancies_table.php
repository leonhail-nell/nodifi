<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('occupancies', function (Blueprint $table) {
            $table->tinyInteger('lender_pepper_is_mailing_residential')->default(0)->after('estimated_term_in_months')->nullable();
        });
    }
};
