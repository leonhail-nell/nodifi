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
            $table
                ->string('vendor_contact_name')
                ->after('vendor_name')
                ->default('');
            $table
                ->foreignId('address_id')
                ->after('kind_id')
                ->nullable()
                ->references('id')
                ->on('addresses')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }
};
