<?php

$resource = 'aux-now-finance-expenses';

return array(

    'resource' => $resource,

    [
        'id'       => '1',
        'action'   => 'create',
        'level'    => 'all',
    ],
    [
        'id'       => '2',
        'action'   => 'read',
        'level'    => 'all',
    ],
    [
        'id'       => '3',
        'action'   => 'update',
        'level'    => 'all',
    ],
    [
        'id'       => '4',
        'action'   => 'delete',
        'level'    => 'all',
    ],
    // -------------------------------------------------
    [
        'id'       => '5',
        'action'   => 'create',
        'level'    => 'organisation',
    ],
    [
        'id'       => '6',
        'action'   => 'read',
        'level'    => 'organisation',
    ],
    [
        'id'       => '7',
        'action'   => 'update',
        'level'    => 'organisation',
    ],
    [
        'id'       => '8',
        'action'   => 'delete',
        'level'    => 'organisation',
    ],
    // -------------------------------------------------
    [
        'id'       => '9',
        'action'   => 'create',
        'level'    => 'group',
    ],
    [
        'id'       => '10',
        'action'   => 'read',
        'level'    => 'group',
    ],
    [
        'id'       => '11',
        'action'   => 'update',
        'level'    => 'group',
    ],
    [
        'id'       => '12',
        'action'   => 'delete',
        'level'    => 'group',
    ],
    // -------------------------------------------------
    [
        'id'       => '13',
        'action'   => 'create',
        'level'    => 'own',
    ],
    [
        'id'       => '14',
        'action'   => 'read',
        'level'    => 'own',
    ],
    [
        'id'       => '15',
        'action'   => 'update',
        'level'    => 'own',
    ],
    [
        'id'       => '16',
        'action'   => 'delete',
        'level'    => 'own',
    ],
    // -------------------------------------------------
    [
        'id'       => '17',
        'action'   => 'create',
        'level'    => 'guest',
    ],
    [
        'id'       => '18',
        'action'   => 'read',
        'level'    => 'guest',
    ],
    [
        'id'       => '19',
        'action'   => 'update',
        'level'    => 'guest',
    ],
    [
        'id'       => '20',
        'action'   => 'delete',
        'level'    => 'guest',
    ],
);