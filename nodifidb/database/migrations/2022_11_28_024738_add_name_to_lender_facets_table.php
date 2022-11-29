<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameToLenderFacetsTable extends Migration
{
    public function up()
    {
        Schema::table('lender_facets', function (Blueprint $table) {
            $table->string('name')->nullable()->after('loan_type');
        });
    }
}
