<?php

declare(strict_types=1);

namespace App\Data\Crm;

final class SyncIntroducerStats
{
    public function __construct(
        public int $accountsProcessed = 0,
        public int $organisationsUpdated = 0,
        public int $organisationsSkippedNewer = 0,
        public int $organisationsUnmatched = 0,
        public int $contactsProcessed = 0,
        public int $contactsSkippedNotIntroducer = 0,
        public int $individualsUpdated = 0,
        public int $individualsSkippedNewer = 0,
        public int $individualsUnmatched = 0,
        public int $introducerUsersAttached = 0,
        public int $introducerUsersSkippedAfx = 0,
    ) {}
}
