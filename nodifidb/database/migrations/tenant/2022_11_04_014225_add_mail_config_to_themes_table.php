<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMailConfigToThemesTable extends Migration
{
    public function up()
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('mail_config')->nullable()->after('slug');
        });
    }
}
