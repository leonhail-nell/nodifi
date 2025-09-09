<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('webhook_subscriptions', function (Blueprint $table) {
            $table
                ->foreignId('group_id')
                ->nullable()
                ->default(null)
                ->after('user_id')
                ->unique()
                ->constrained('groups');

            $table
                ->json('events')
                ->default(null)
                ->nullable()
                ->after('group_id');
        });

        Schema::table('webhook_subscriptions', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
