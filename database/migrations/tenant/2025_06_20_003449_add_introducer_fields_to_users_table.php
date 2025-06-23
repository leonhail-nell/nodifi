<?php

declare(strict_types=1);

use App\Enums\Platform;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->default(null)->change();
            $table->string('platform')->default(Platform::Nodifi)->after('default_group_id');
            $table->string('nodificrm_id')->nullable()->default(null)->after('active');
        });
    }
};
