<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBoxesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boxes', function (Blueprint $table) {
            
            $table->dropColumn(['folder_id']);
            
            $table->string('iframe_url', 255)->after('application_id')->nullable();
            $table->string('token', 255)->after('application_id')->nullable();
            $table->bigInteger('folder')->after('application_id')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {       
        Schema::table('boxes', function (Blueprint $table) {   
	          
			$table->string('folder_id', 20)->after('application_id')->nullable();
		    
		    $table->dropColumn(['folder', 'token', 'iframe_url']);
		    
        });
    }
}
