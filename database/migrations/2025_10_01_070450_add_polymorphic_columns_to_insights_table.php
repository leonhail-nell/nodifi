<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights', function (Blueprint $table) {
            $table
                ->string('for_type')
                ->after('application_id')
                ->default('');

            $table
                ->unsignedBigInteger('for_id')
                ->after('for_type')
                ->default(0);

            $table->index(['for_type', 'for_id']);
        });
    }
};
