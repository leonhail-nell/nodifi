<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

/**
 * @group Widget
 */
class InitializeControllerTest extends WidgetControllerTest
{
    protected string $routeName = 'widget.initialize';

    /** @test */
    public function it_returns_widget_data()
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
