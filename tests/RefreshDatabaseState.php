<?php

namespace Tests;

class RefreshDatabaseState
{
    /** @var array<string, bool> */
    public static $migrated = [
        'knowledge' => false,
        'mysql' => false,
        'quotes' => false,
    ];
}
