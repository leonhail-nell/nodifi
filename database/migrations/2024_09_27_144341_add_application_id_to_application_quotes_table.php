<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('application_quotes', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->after('id');

            $table
                ->foreign('application_id')
                ->references('id')
                ->on('applications')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
