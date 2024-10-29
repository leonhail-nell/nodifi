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
            $table->after('email', function (Blueprint $table) {
                $table->string('account_name')->nullable()->default(null);
                $table->string('bsb_number')->nullable()->default(null);
                $table->string('account_number')->nullable()->default(null);
            });
        });
    }
};
