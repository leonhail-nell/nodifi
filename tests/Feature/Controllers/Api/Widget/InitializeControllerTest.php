<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('Widget')]
class InitializeControllerTest extends WidgetController
{
    protected string $routeName = 'widget.initialize';

    #[Test]
    public function it_returns_widget_data(): void
    {
        $this->postJson($this->route, [], [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->resolveActor('admin')->groups->first()->id,
                $this->resolveActor('admin')->id
            ),
        ])
            ->assertOk()
            ->assertJsonStructure([
                'user',
                'group',
                'tenant',
            ]);
    }
}
