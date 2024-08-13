<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mycrm_id')->nullable()->default(null)->after('active');
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->string('mycrm_id')->nullable()->default(null)->after('crm');
        });
    }
};
