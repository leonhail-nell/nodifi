<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('sms_messages', function (Blueprint $table) {
            $table->unsignedBigInteger('application_id')->nullable()->change();
            $table->foreignId('individual_id')->nullable()->after('recipient_id')->constrained('individuals');
        });

        DB::statement(<<<'SQL'
            ALTER TABLE sms_messages
            ADD CONSTRAINT sms_messages_context_check CHECK (
                (application_id IS NOT NULL AND individual_id IS NULL)
                OR (application_id IS NULL AND individual_id IS NOT NULL)
            )
            SQL);
    }
};
