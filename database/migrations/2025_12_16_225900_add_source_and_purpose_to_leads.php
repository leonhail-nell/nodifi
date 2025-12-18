<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table
                ->string('source')
                ->nullable()
                ->after('client_permission_given');

            $table
                ->string('purpose')
                ->nullable()
                ->after('loan_type');

            $table
                ->string('best_time_to_contact')
                ->nullable()
                ->after('client_permission_given');
        });
    }
};
