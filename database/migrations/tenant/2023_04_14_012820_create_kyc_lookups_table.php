<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kyc\LookupStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('kyc_lookups', function (Blueprint $table) {
            $table->id();
            $table->ulid('guid')->unique();
            $table->foreignId('user_id')->nullable()->default(null);
            $table->string('entity')->nullable()->default(null);
            $table->string('abn', 11)->nullable()->default(null);
            $table->string('acn', 9)->nullable()->default(null);
            $table->string('external_reference')->nullable()->default(null);
            $table->string('source');
            $table->string('status')->default(LookupStatus::Pending->name);

            $table->timestamps();
        });
    }
};
