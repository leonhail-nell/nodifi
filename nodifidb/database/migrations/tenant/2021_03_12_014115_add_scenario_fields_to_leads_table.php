<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScenarioFieldsToLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('business_1_abn_number', 30)->after('person_1_other_phone')->nullable();
            $table->string('business_1_gst_registered', 20)->after('business_1_abn_number')->nullable();
            $table->string('name', 80)->after('notes')->nullable();
            $table->text('description')->after('name')->nullable();
            $table->text('strengths')->after('description')->nullable();
            $table->text('concerns')->after('strengths')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['business_1_abn_number', 'business_1_gst_registered', 'name', 'description', 'strengths', 'concerns']);
        });
    }
}
