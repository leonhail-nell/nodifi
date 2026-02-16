<?php

declare(strict_types=1);

use App\Quotes\Institutions\MoneyTechCommercial\Enums\AssetType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('money_tech_commercial_base_rates', function (Blueprint $table) {
            $table->id();
            $table->string('asset_type')->default(AssetType::Primary);
            $table->boolean('has_property')->default(false);
            $table->decimal('rate', 4, 2);
        });
    }
};
