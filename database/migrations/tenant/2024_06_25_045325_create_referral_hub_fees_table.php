<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('referral_hub_fees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('referral_hub_id');
            $table->string('loan_type');
            $table->string('fee_type');
            $table->json('flat_fees')->nullable()->default(null);
            $table->json('percentage_fees')->nullable()->default(null);
            $table->timestamps();

            $table->foreign('referral_hub_id')->references('id')->on('referral_hubs')->onUpdate('cascade')->onDelete('cascade');
        });
    }
};
