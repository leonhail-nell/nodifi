<?php

declare(strict_types=1);

use App\Models\Passport\Client;
use Tests\TestCase;

uses(TestCase::class);

describe(Client::class, function () {
    it('handles empty scopes consistently', function (array|string|null $scopes, ?array $expected) {
        expect(Client::make([
            'scopes' => $scopes,
        ]))->scopes->toBe($expected);
    })->with([
        'null' => [null, null],
        'empty string' => ['', null],
        'empty array' => [[], null],
        'single scope' => [['one.scope'], ['one.scope']],
        'multiple scopes' => [['first.scope', 'second.scope'], ['first.scope', 'second.scope']],
    ]);
});
