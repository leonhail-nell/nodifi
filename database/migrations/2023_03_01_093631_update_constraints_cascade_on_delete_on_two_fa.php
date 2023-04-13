<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateConstraintsCascadeOnDeleteOnTwoFa extends Migration
{
    public function up()
    {
        Schema::table('nova_twofa', function (Blueprint $table) {
        });
    }
}
