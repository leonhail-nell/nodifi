<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderSlugInLenderSubmissionsTable extends Migration
{
    public function up()
    {
        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->string('lender_quote_algorithm_slug')->nullable()->after('lender_id')->index();
        });
    }
}
