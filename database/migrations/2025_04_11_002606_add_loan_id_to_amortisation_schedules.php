<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('amortisation_schedules', function (Blueprint $table) {
            $table
                ->foreignId('calculator_id')
                ->nullable()
                ->change();

            $table
                ->foreignId('loan_id')
                ->nullable()
                ->after('id');

            $table
                ->foreign('loan_id')
                ->references('id')
                ->on('loans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
