<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsAndGroupUserTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->integer('created_by_user_id')->unsigned();
            $table->timestamps();
            // foreign keys
            $table->foreign('created_by_user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('group_user', function (Blueprint $table) {
            $table->bigInteger('group_id')->unsigned();
            $table->integer('user_id')->unsigned();
            // foreign keys
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('group_user', function (Blueprint $table) {
            $table->dropForeign('group_user_group_id_foreign');
            $table->dropForeign('group_user_user_id_foreign');
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign('groups_created_by_user_id_foreign');
        });

        Schema::dropIfExists('group_user');
        Schema::dropIfExists('groups');
    }
}
