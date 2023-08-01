<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * @group Widget
 */
class ServeScriptControllerTest extends TestCase
{
    /**
     * @test
     */
    public function it_serves_javascript(): void
    {
        $fakeDisk = Storage::fake('local');
        Storage::shouldReceive('build')->andReturn($fakeDisk);
        $fakeDisk->put('/widget/widget.js', '// This is the script.');

        $this->get(route('widget.nodificx'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/javascript; charset=UTF-8')
            ->assertContent('// This is the script.');
    }
}
