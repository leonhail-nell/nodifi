<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\PasswordReset;
use App\User;
use Illuminate\Auth\Passwords\DatabaseTokenRepository;
use Illuminate\Support\Facades\App;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Browser\Components\TopBar;
use Tests\Browser\Pages\ForgotPasswordPage;
use Tests\Browser\Pages\HomePage;
use Tests\Browser\Pages\LoginPage;
use Tests\Browser\Pages\ResetPasswordPage;
use Tests\TenantedDuskTestCase;

#[Group('Browser')]
class LoginTest extends TenantedDuskTestCase
{
    #[Test]
    public function it_logs_into_and_out_of_nodifi(): void
    {
        $this->browse(function (Browser $browser) {
            $browser
                ->visit(new LoginPage())
                ->doLoginForm('admin.testing', 'password')
                ->assertSee('These credentials do not match our records.')
                ->doLoginForm('admin.testing', '')
                ->assertSee('The password field is required.')
                ->doLoginForm()
                ->on(new HomePage())
                ->pause(1000) // Wait for the frontend to select a default group.
                ->within(new TopBar(), fn (Browser $browser) => $browser
                    ->clickLogoutButton()
                )
                ->on(new LoginPage());
        });
    }

    #[Test]
    public function it_does_the_password_reset_flow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser
                ->visit(new LoginPage())
                ->clickForgotPasswordButton()
                ->on(new ForgotPasswordPage())
                ->doForgotPasswordForm('asdf')
                ->assertSee('The email must be a valid email address.')
                ->doForgotPasswordForm()
                ->assertSee('If an account exists, a password reset email will be sent with instructions to reset your password.');

            $this->assertEquals(1, PasswordReset::count());

            $tokenRepository = App::make(DatabaseTokenRepository::class, [
                'table' => 'password_resets',
                'hashKey' => '',
            ]);
            $token = PasswordReset::first()->forceFill([
                'token' => $tokenRepository->create(User::where('email', 'testing.admin@nodifi.com.au')->first()),
            ]);

            $browser
                ->visit(new ResetPasswordPage($token->token))
                ->doPasswordResetForm('testing.admin@nodifi.com.au', 'EvenCoolerPass23$', 'EvenCoolerPass22$')
                ->assertSee('The password confirmation does not match.')
                ->doPasswordResetForm('testing.admin@nodifi.com.au', 'EvenCoolerPass23$', 'EvenCoolerPass23$')
                ->on(new LoginPage())
                ->doLoginForm('testing.admin', 'EvenCoolerPass23$')
                ->on(new HomePage());
        });
    }
}
