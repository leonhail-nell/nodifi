<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('application_id');
            $table->text('sf_comment_body')->nullabe();
            $table->string('sf_file_note')->nullabe();
            $table->string('sf_lead')->nullabe();
            $table->string('sf_opportunity')->nullabe();
            $table->tinyInteger('sf_is_published')->nullabe();
            $table->dateTime('sf_created_date')->nullabe();
            $table->dateTime('sf_last_modified_date')->nullabe();
            $table->string('sf_created_by')->nullabe();
            $table->string('sf_creator_name')->nullabe();
            $table->string('sf_last_modified_by')->nullabe();
            $table->string('sf_last_modified_by_name')->nullabe();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('file_notes', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
        });

        Schema::dropIfExists('file_notes');
    }
}
