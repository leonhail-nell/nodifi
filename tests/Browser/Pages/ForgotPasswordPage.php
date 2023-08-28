<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ForgotPasswordPage extends Page
{
    public function url(): string
    {
        return route('password.request');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('Forgot Password - Nodifi');
    }

    public function elements(): array
    {
        return [
            '@send' => '#sendButton',
            '@email' => '#email',
        ];
    }

    public function doForgotPasswordForm(Browser $browser, string $email = 'testing.admin@nodifi.com.au'): void
    {
        $browser
            ->type('@email', $email)
            ->click('@send')
            ->waitForInertia();
    }
}
