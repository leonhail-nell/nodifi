<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            
            $table->longText('settlement_docs_req')->after('hybrid_tnf')->nullable();
            $table->text('approval_condition')->after('hybrid_tnf')->nullable();
            $table->date('closed_date')->after('hybrid_tnf')->nullable();
            $table->date('approval_date')->after('hybrid_tnf')->nullable();
            $table->date('settlement_date')->after('hybrid_tnf')->nullable();
            $table->string('settlement_officer_name', 255)->after('hybrid_tnf')->nullable();
            $table->string('credit_office_name', 255)->after('hybrid_tnf')->nullable();
            $table->string('stage', 255)->after('hybrid_tnf')->nullable();
            $table->string('status', 255)->after('hybrid_tnf')->nullable();
            $table->tinyInteger('locked')->after('hybrid_tnf')->default(0);
            $table->tinyInteger('edited')->after('hybrid_tnf')->default(0);
            $table->string('target', 255)->after('hybrid_tnf')->nullable();
            
        });
    }

}