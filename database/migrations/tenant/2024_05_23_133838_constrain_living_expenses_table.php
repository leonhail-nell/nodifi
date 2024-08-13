<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('living_expenses', function (Blueprint $table) {
            $table->unique(['expense_id', 'type']);
            $table->dropColumn('deleted_at');
        });
    }
};
