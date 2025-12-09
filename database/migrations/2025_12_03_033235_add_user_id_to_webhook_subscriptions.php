<?php

declare(strict_types=1);

use App\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('webhook_subscriptions', callback: function (Blueprint $table) {
            $table->foreignIdFor(User::class, 'user_id')->nullable()->default(null)->after('group_id');
        });
    }
};
