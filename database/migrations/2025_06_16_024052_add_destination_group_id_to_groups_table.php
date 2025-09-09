<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table
                ->foreignId('destination_group_id')
                ->nullable()
                ->default(null)
                ->after('organisation_id')
                ->comment('Introducer group that this group refers to')
                ->references('id')
                ->on('groups')
                ->constrained();
        });
    }
};
