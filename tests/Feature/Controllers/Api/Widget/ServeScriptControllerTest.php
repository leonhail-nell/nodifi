<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class);

it('serves javascript', function () {
    $fakeDisk = Storage::fake('local');
    Storage::shouldReceive('build')->andReturn($fakeDisk);
    $fakeDisk->put('/widget/widget.js', '// This is the script.');

    $this->get(route('widget.nodificx'))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/javascript; charset=UTF-8')
        ->assertContent('// This is the script.');
});
