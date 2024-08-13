<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->integer('one_score')->nullable()->after('comprehensive_credit_score_source');
            $table->integer('one_to_one_score')->nullable()->after('one_score');
            $table->integer('negative_data_score')->nullable()->after('one_to_one_score');

            $table->string('proof_of_age_card_number')->nullable()->after('passport_country_of_issue');
            $table->string('proof_of_age_card_state')->nullable()->after('proof_of_age_card_number');
        });
    }
};
