<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->unsignedBigInteger('noteable_id')->after('id')->nullable();
            $table->string('noteable_type')->after('noteable_id')->nullable();
            $table->index(['noteable_id', 'noteable_type']);
        });
    }
};
