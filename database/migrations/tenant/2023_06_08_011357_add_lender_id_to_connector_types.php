<?php

use App\Models\Application\Lender;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('connector_types', function (Blueprint $table) {
            $table
                ->foreignIdFor(Lender::class)
                ->nullable()
                ->default(null)
                ->after('id')
                ->constrained('lenders');
        });
    }
};
