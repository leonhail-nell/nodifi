<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('group_lender', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id')->references('id')->on('groups');
            $table->unsignedBigInteger('lender_id')->references('id')->on('lenders');
            $table->unique(['group_id', 'lender_id']);
            $table->boolean('show_on_privacy')->default(true);
            $table->timestamps();
        });
    }
};
