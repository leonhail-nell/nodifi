<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderPlentiIsClosedColumnInLiabilitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('liabilities', function (Blueprint $table) {
            $table->tinyInteger('lender_plenti_is_closed')->after('to_be_paid_out')->default(0)->nullable();
        });
    }
}
