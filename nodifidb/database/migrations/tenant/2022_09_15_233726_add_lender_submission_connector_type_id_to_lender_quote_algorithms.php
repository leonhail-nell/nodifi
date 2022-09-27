<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderSubmissionConnectorTypeIdToLenderQuoteAlgorithms extends Migration
{
    public function up()
    {
        Schema::table('lender_quote_algorithms', function (Blueprint $table) {
            $table
                ->unsignedBigInteger('lender_submission_connector_type_id')
                ->nullable()
                ->default(null)
                ->after('lender_id');

            $table
                ->foreign('lender_submission_connector_type_id', 'lqa_lender_submission_connector_type_fk')
                ->references('id')
                ->on('connector_types')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }
}
