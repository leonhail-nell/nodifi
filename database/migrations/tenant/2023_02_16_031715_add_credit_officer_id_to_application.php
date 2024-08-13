<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedInteger('credit_officer_user_id')->nullable();
            $table->foreign('credit_officer_user_id')->references('id')->on('users');
        });
    }
};
