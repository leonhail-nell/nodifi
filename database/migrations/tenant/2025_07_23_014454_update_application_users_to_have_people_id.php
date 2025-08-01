<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('application_user', function (Blueprint $table) {
            $table->foreignId('people_id')
                ->nullable()
                ->default(null)
                ->constrained('people');
            $table->timestamps();
        });
    }
};
