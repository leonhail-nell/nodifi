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
                ->boolean('is_applied')
                ->after('is_hidden')
                ->default(false);
        });
    }
};
