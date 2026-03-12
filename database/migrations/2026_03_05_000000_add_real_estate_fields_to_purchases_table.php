<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->foreignId('property_address_id')
                ->nullable()
                ->after('address_id')
                ->constrained('addresses')
                ->cascadeOnDelete();

            $table->decimal('stamp_duty', 12, 2)->nullable()->after('purchase_price');
            $table->decimal('gst_on_property', 12, 2)->nullable()->after('stamp_duty');
            $table->string('valuer_name')->nullable()->after('gst_on_property');
            $table->string('valuation_method')->nullable()->after('valuer_name');
            $table->date('valuation_date')->nullable()->after('valuation_method');
            $table->decimal('valuation_amount', 12, 2)->nullable()->after('valuation_date');
        });
    }
};
