<?php

declare(strict_types=1);

use App\Enums\QuoteType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->after('loan_product', function (Blueprint $table) {
                $table->string('product_type')->nullable()->default(null);
                $table->string('quote_type')->default(QuoteType::Standalone->value);
            });
        });
    }
};
