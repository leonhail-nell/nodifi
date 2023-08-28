<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ResetPasswordPage extends Page
{
    public function __construct(private string $token)
    {
    }

    public function url(): string
    {
        return route('password.reset', [
            'token' => $this->token,
        ]);
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('Reset Password - Nodifi');
    }

    public function elements(): array
    {
        return [
            '@email' => '#email',
            '@password' => '#password > input',
            '@confirm' => '#confirm > input',
            '@reset' => '#resetButton',
        ];
    }

    public function doPasswordResetForm(Browser $browser, string $email, string $password, string $confirm): void
    {
        $browser
            ->type('@email', $email)
            ->type('@password', $password)
            ->type('@confirm', $confirm)
            ->click('@reset')
            ->waitForInertia();
    }
}
