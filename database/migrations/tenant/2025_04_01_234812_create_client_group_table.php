<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('client_group', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id')->references('id')->on('oauth_clients');
            $table->unsignedBigInteger('group_id')->references('id')->on('groups');
        });
    }
};
