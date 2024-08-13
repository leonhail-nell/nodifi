<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('referral_hubs_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('groups');
            $table->foreignId('referral_hub_id')->constrained('referral_hubs');
            $table->foreignId('referral_hub_agreement_terms_id')->constrained('referral_hubs_agreement_terms');
            $table->foreignId('created_by_id')->constrained('users');
            $table->foreignId('executed_by_id')->nullable()->constrained('users');
            $table->dateTime('executed_at')->nullable();
            $table->foreignId('terminated_by_id')->nullable()->constrained('users');
            $table->dateTime('terminated_at')->nullable();
            $table->datetimes();
            $table->softDeletesDatetime();
        });
    }
};
