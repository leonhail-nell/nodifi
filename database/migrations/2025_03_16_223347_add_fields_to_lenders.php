<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lenders', function (Blueprint $table) {
            $table->after('active', function (Blueprint $table) {
                $table->boolean('on_panel')->default(false);
                $table->bigInteger('group_id')->default(null)->nullable()->references('id')->on('groups');
                $table->string('invoice_to_name')->nullable();
                $table->string('coc_name')->nullable();
                $table->string('logo_url')->nullable();
            });
        });
    }
};
