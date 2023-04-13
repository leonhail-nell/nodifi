<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoxFolderIdToLenders extends Migration
{
    public function up()
    {
        Schema::table('lenders', function (Blueprint $table) {
            $table->string('box_folder_id')->before('created_at')->nullable();
        });
    }
}
