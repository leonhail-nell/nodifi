<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('privacy_disclosures', function (Blueprint $table) {
            $table->unsignedBigInteger('loan_writer_id')->nullable()->default(null)->after('person_id');
            $table->foreign('loan_writer_id')->references('id')->on('users');
        });
    }
};
