<?php

declare(strict_types=1);

namespace App\Providers;

use App\Data\NotificationData;
use App\Enums\NotificationType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\ServiceProvider;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia;

class InertiaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->addResponseMacros();

        if ($this->app->environment('testing')) {
            $this->addTestingMacros();
        }
    }

    private function addResponseMacros()
    {
        RedirectResponse::macro('withNotification', function (NotificationType $type, string $title, string $message) {
            /** @var \Illuminate\Http\RedirectResponse $this */
            return tap($this, fn ($response) => $response->getSession()->flash(
                'notification',
                NotificationData::from([
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                ])
            ));
        });
    }

    private function addTestingMacros()
    {
        TestResponse::macro('assertInertiaHasPagination', function (string $prop) {
            // @phpstan-ignore-next-line
            return $this
                ->assertInertia(fn (AssertableInertia $page) => $page
                    ->has($prop, fn (AssertableInertia $scenarios) => $scenarios
                        ->has('data')
                        ->has('links', fn (AssertableInertia $links) => $links
                            ->each(fn (AssertableInertia $link) => $link
                                ->hasAll([
                                    'active',
                                    'label',
                                    'url',
                                ])
                            )
                        )
                        ->has('meta', fn (AssertableInertia $meta) => $meta
                            ->hasAll([
                                'current_page',
                                'first_page_url',
                                'from',
                                'last_page',
                                'last_page_url',
                                'next_page_url',
                                'path',
                                'per_page',
                                'prev_page_url',
                                'to',
                                'total',
                            ])
                        )
                    )
                );
        });

        TestResponse::macro('assertInertiaHasNotification', function (NotificationType $type) {
            // @phpstan-ignore-next-line
            return $this->assertInertia(fn (AssertableInertia $page) => $page
                ->whereNot('notification', null)
                ->has('notification', fn (AssertableInertia $notification) => $notification
                    ->where('type', $type->value)
                    ->has('title')
                    ->has('message')
                )
            );
        });

        TestResponse::macro('assertInertiaHasErrors', function (...$fields) {
            // @phpstan-ignore-next-line
            return $this->assertInertia(fn (AssertableInertia $page) => $page
                ->has('errors', fn (AssertableInertia $errors) => $errors
                    ->hasAll($fields)
                )
            );
        });
    }
}
