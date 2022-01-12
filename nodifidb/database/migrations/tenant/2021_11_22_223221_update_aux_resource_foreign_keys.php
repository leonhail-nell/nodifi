<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAuxResourceForeignKeys extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aux_plenti_people', function (Blueprint $table) {
            
            $table->dropColumn(['personable_type','personable_id']);
            $table->unsignedInteger('application_id')->after('id')->nullable();
            $table->unsignedInteger('person_id')->after('application_id')->nullable();

        });
        
        Schema::table('aux_plenti_incomes', function (Blueprint $table) {

            $table->dropColumn(['incomeable_type','incomeable_id']);
            $table->unsignedInteger('application_id')->after('id')->nullable();
            $table->unsignedInteger('income_id')->after('application_id')->nullable();

        });
        
        Schema::table('aux_plenti_loans', function (Blueprint $table) {

            $table->dropColumn(['loanable_type','loanable_id']);
            $table->unsignedInteger('application_id')->after('id')->nullable();
            $table->unsignedInteger('loan_id')->after('application_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('aux_plenti_people', function (Blueprint $table) {

            $table->dropColumn(['application_id','person_id']);
            $table->morphs('personable');

        });
        
        Schema::table('aux_plenti_incomes', function (Blueprint $table) {

            $table->dropColumn(['application_id','income_id']);
            $table->morphs('incomeable');

        });
        
        Schema::table('aux_plenti_loans', function (Blueprint $table) {

            $table->dropColumn(['application_id','loan_id']);
            $table->morphs('loanable');

        });
    }
}
