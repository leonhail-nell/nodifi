<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        // Passport v13 changed oauth_clients.id from bigIncrements to UUID.
        // Must drop FK constraints, remove AUTO_INCREMENT, change column types,
        // then restore FK constraints.

        // Drop foreign keys referencing oauth_clients.id
        Schema::table('event_logs', fn ($t) => $t->dropForeign(['client_id']));

        // oauth_clients.id: bigIncrements -> uuid
        // Must strip AUTO_INCREMENT before dropping primary key in MySQL.
        DB::statement('ALTER TABLE oauth_clients MODIFY COLUMN id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE oauth_clients DROP PRIMARY KEY');
        DB::statement('ALTER TABLE oauth_clients MODIFY COLUMN id VARCHAR(36) NOT NULL');
        DB::statement('ALTER TABLE oauth_clients ADD PRIMARY KEY (id)');

        // oauth_personal_access_clients.client_id: unsignedBigInteger -> varchar(36)
        DB::statement('ALTER TABLE oauth_personal_access_clients MODIFY COLUMN client_id VARCHAR(36) NOT NULL');

        // oauth_auth_codes.client_id: unsignedBigInteger -> varchar(36)
        DB::statement('ALTER TABLE oauth_auth_codes MODIFY COLUMN client_id VARCHAR(36) NOT NULL');

        // oauth_access_tokens.client_id: unsignedBigInteger -> varchar(36)
        DB::statement('ALTER TABLE oauth_access_tokens MODIFY COLUMN client_id VARCHAR(36) NOT NULL');

        // event_logs.client_id: unsignedBigInteger -> varchar(36)
        DB::statement('ALTER TABLE event_logs MODIFY COLUMN client_id VARCHAR(36) NULL');

        // client_group.client_id: unsignedBigInteger -> varchar(36)
        DB::statement('ALTER TABLE client_group MODIFY COLUMN client_id VARCHAR(36) NOT NULL');

        // Restore foreign key constraint on event_logs
        Schema::table('event_logs', fn ($t) => $t->foreign('client_id')->references('id')->on('oauth_clients')->cascadeOnDelete());
    }
};
