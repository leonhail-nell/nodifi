<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('individuals', function (Blueprint $table) {
            $table
                ->bigInteger('box_folder_id')
                ->after('introducer_bank_account_number')
                ->nullable();
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table
                ->bigInteger('box_folder_id')
                ->after('introducer_bank_account_number')
                ->nullable();
        });
    }
};
