<?php

declare(strict_types=1);

use App\Enums\FinancialMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table
                ->string('balloon_method')
                ->after('balloon_requested')
                ->default(FinancialMethod::Dollar->value);

            $table
                ->float('balloon_percentage')
                ->nullable()
                ->after('balloon_method');
        });
    }
};
