<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->after('tmd_client_recommendation_reason_other', function (Blueprint $table) {
                $table->string('document_id')->nullable()->default(null)->after('application_id');
                $table->datetime('document_sent_at')->nullable()->default(null)->after('tmd_client_recommendation_reason_other');
            });
        });
    }
};
