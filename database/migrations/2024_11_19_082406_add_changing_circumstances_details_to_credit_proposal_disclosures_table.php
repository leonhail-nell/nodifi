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
                ->text('changing_circumstances_details')
                ->after('has_changing_circumstances')
                ->nullable();
        });
    }
};
