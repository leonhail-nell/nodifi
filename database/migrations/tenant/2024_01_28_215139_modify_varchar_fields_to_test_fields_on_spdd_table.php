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
            $table->text('why_this_lender')->change();
            $table->text('looking_for')->change();
            $table->text('priorities')->change();
            $table->text('needs_objectives')->change();
            $table->text('other_priorities')->change();
        });
    }
};
