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
            $table->text('why_this_lender')->nullable()->default(null)->change();
            $table->text('looking_for')->nullable()->default(null)->change();
            $table->text('priorities')->nullable()->default(null)->change();
            $table->text('needs_objectives')->nullable()->default(null)->change();
            $table->text('other_priorities')->nullable()->default(null)->change();
        });
    }
};
