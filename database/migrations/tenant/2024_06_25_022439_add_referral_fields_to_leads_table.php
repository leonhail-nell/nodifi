<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('employer_name')->default('')->after('lead_type');
            $table->boolean('client_permission_given')->default(false)->after('employer_name');
        });
    }
};
