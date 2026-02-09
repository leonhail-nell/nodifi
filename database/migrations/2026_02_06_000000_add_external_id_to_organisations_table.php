<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('owning_broker_group_id');
            $table->unique(['owning_broker_group_id', 'external_id']);
        });
    }
};
