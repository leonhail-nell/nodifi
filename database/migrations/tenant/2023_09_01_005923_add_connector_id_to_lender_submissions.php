<?php

use App\Models\Application\Connector;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->foreignIdFor(Connector::class)->nullable()->default(null)->after('lender_id');
        });
    }
};
