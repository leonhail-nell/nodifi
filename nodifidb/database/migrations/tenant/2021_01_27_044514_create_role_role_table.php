<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoleRoleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('role_role', function (Blueprint $table)
        {
            $table->string('assigner_role_id');
            $table->string('assignee_role_id');

            // foreign keys
            $table->foreign('assigner_role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('assignee_role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('role_role');
    }
}
