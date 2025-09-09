<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('credit_proposal_disclosures', function (Blueprint $table) {
            $table
                ->boolean('has_changing_circumstances')
                ->nullable()
                ->after('tmd_client_recommendation_reason_other')
                ->comment('Does any party to this application expect any changes to their financial circumstances in the foreseeable future that may affect their ability to repay this loan?');
        });
    }
};
