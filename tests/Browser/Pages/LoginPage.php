<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class LoginPage extends Page
{
    public function url(): string
    {
        return route('login');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('Login - Nodifi');
    }

    public function elements(): array
    {
        return [
            '@login' => '#submitLoginButton',
            '@forgot-password' => '#forgotPasswordLink',
            '@email' => '#email',
            '@password' => '#password > input',
        ];
    }

    public function doLoginForm(Browser $browser, string $email = 'testing.admin', string $password = 'secret')
    {
        $browser
            ->type('@email', $email)
            ->type('@password', $password)
            ->click('@login')
            ->waitForInertia();
    }

    public function clickForgotPasswordButton(Browser $browser)
    {
        $browser
            ->click('@forgot-password')
            ->waitForInertia();
    }
}
