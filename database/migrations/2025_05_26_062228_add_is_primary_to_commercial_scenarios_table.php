<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_scenarios', function (Blueprint $table) {
            $table->boolean('is_primary')->default(false)->after('debt_servicing_method');
        });
    }
};
