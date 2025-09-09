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
            $table->string('legal_name')->after('name')->nullable()->default(null);
            $table->string('abn')->before('created_at')->nullable()->default(null);
            $table->string('phone')->before('created_at')->nullable()->default(null);
            $table->string('email')->before('created_at')->nullable()->default(null);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('contractor_abn')->before('created_at')->nullable()->default(null);
            $table->string('broker_manager')->before('created_at')->nullable()->default(null);
            $table->date('birthday')->before('created_at')->nullable()->default(null);
        });

        Schema::table('user_settings', function (Blueprint $table) {
            $table->boolean('introducer')->before('created_at')->nullable()->default(false);
            $table->boolean('introducer_support')->before('created_at')->nullable()->default(false);
        });
    }
};
