<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('bank_statement_callbacks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table
                ->unsignedBigInteger('bank_statement_request_id')
                ->nullable();

            $table
                ->foreign('bank_statement_request_id')
                ->references('id')
                ->on('bank_statement_requests')
                ->nullable();

            $table
                ->longText('raw_data')
                ->nullable()
                ->default(null);

            $table->timestamps();
        });
    }
};
