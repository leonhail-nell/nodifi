<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('referral_hub_agreements', function (Blueprint $table) {
            $table->text('rendered_terms')->after('referral_hub_agreement_terms_id')->nullable()->default(null);
        });
    }
};
