<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCreditOfficerIdToApplication extends Migration
{
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedInteger('credit_officer_user_id')->nullable();
            $table->foreign('credit_officer_user_id')->references('id')->on('users');
        });
    }
}
