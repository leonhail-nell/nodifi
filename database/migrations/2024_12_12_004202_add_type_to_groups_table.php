<?php

declare(strict_types=1);

use App\Enums\BrokerType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->string('broker_type')
                ->after('group_type')
                ->default(BrokerType::Other->value);
        });
    }
};
