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
        Schema::create('terms', function (Blueprint $table) {
            $table->increments('id');
            $table->longText('content');
            $table->timestamps();
        });

        Schema::create('term_groups', function (Blueprint $table) {
            $table->increments('id');
            $table->string('slug');
            $table->timestamps();
        });

        Schema::create('commitments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('committer_user_id')->nullable();
            $table->unsignedInteger('application_id')->nullable();
            $table->timestamps();

            // foreign keys
            $table->foreign('committer_user_id')->references('id')->on('users');
            $table->foreign('application_id')->references('id')->on('applications');
        });

        // pivot tables
        Schema::create('commitmentables', function (Blueprint $table) {
            $table->unsignedBigInteger('commitment_id');
            $table->morphs('commitmentable');
        });

        Schema::create('term_term_group', function (Blueprint $table) {
            $table->unsignedInteger('term_id');
            $table->unsignedInteger('term_group_id');

            // foreign keys
            $table->foreign('term_id')->references('id')->on('terms');
            $table->foreign('term_group_id')->references('id')->on('term_groups');
        });

        Schema::create('commitment_term', function (Blueprint $table) {
            $table->unsignedBigInteger('commitment_id');
            $table->unsignedInteger('term_id');

            // foreign keys
            $table->foreign('commitment_id')->references('id')->on('commitments');
            $table->foreign('term_id')->references('id')->on('terms');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->dropForeignKeys();

        Schema::dropIfExists('term_term_group');
        Schema::dropIfExists('commitment_term');

        Schema::dropIfExists('commitmentables');

        Schema::dropIfExists('terms');
        Schema::dropIfExists('term_groups');
        Schema::dropIfExists('commitments');
    }

    private function dropForeignKeys()
    {
        Schema::table('term_term_group', function (Blueprint $table) {
            $table->dropForeign(['term_id']);
            $table->dropForeign(['term_group_id']);
        });

        Schema::table('commitment_term', function (Blueprint $table) {
            $table->dropForeign(['commitment_id']);
            $table->dropForeign(['term_id']);
        });

        Schema::table('commitments', function (Blueprint $table) {
            $table->dropForeign(['committer_user_id']);
            $table->dropForeign(['application_id']);
        });
    }
};
