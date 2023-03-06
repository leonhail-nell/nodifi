<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->string('guid', 64)->after('id')->nullable();
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->longText('results')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->dropColumn(['guid']);
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->text('results')->change();
        });
    }
};
