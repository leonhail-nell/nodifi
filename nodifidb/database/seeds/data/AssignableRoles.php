<?php

/**
 * note:
 *
 * * matrix of assignable roles for admin, user managers, and base
 * * The strings here are role IDs
 */

return array(
    // - admin
    '1-1' => [
        '2-1', '2-2', '2-3',
        '3-1', '3-2', '3-3',
        '4-1', '4-2', '4-3',
        '5-1', '5-2', '5-3',
    ],

    // - tenant
    '2-3' => [
        '3-1', '3-2', '3-3',
        '4-1', '4-2', '4-3',
        '5-1', '5-2', '5-3',
    ],

    // - organisation
    '3-3' => [
        '4-1', '4-2', '4-3',
        '5-1', '5-2', '5-3',
    ],

    // - group
    '4-3' => [
        '5-1', '5-2', '5-3',
    ],

    // - base
    '6-1' => ['5-1'],
);