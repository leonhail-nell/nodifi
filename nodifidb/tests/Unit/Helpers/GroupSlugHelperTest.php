<?php

namespace Tests\Unit\Helpers;

use App\Http\Controllers\EmailController;
use App\Mail\SendMail;
use App\Models\Application\Theme;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class GroupSlugHelperTest extends TenantedTestCase
{
    use WithFaker;

    protected array $mailConfig = [
        'driver' => 'smtp',
        'host' => 'smtp.nodifi.test',
        'port' => '587',
        'username' => 'testing.user',
        'password' => 'testing.password',
        'encryption' => 'tls',
        'from' => [
            'address' => 'testing.sender@nodifi.test',
            'name' => 'Testing Sender',
        ],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        config(['mail.testing' => $this->mailConfig]);
    }

    /** @test */
    public function should_return_a_valid_active_theme_slug_from_application()
    {
        /** @var \App\Models\Application\Theme */
        $emailTheme = FactoryHelpers::factory('themes')->create();

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($emailTheme);

        $this->assertSame($emailTheme->slug, getGroupSlug([
            'application' => $application,
        ]));
    }

    /** @test */
    public function should_return_null_when_no_active_theme_slug_is_found_from_application()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $this->assertNull(getGroupSlug([
            'application' => $application,
        ]));
    }

    /** @test */
    public function should_return_authenticated_users_group_active_email_theme_slug_when_application_is_not_present()
    {
        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $this->assertSame($group->activeEmailTheme->slug, getGroupSlug());
    }

    /** @test */
    public function should_return_null_when_group_is_not_set_to_authenticated_user()
    {
        /** @var \App\User */
        $user = $this->resolveActor('admin');

        Auth::login($user);

        $this->assertNull(getGroupSlug());
    }

    /** @test */
    public function should_return_null_when_no_active_email_theme_found_from_authenticated_user()
    {
        $group = FactoryHelpers::factory('groups')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $this->assertNull(getGroupSlug());
    }

    /** @test */
    public function should_return_null_when_no_authenticated_user_or_application_is_set()
    {
        $this->assertNull(getGroupSlug());
    }

    /** @test */
    public function should_prioritise_application_group_slug_when_authenticated_user_and_application_are_present()
    {
        /** @var \App\Models\Application\Theme */
        $appEmailTheme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($appEmailTheme);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $this->assertSame($appEmailTheme->slug, getGroupSlug([
            'application' => $application,
        ]));
    }

    /** @test */
    public function should_return_authenticated_users_first_group_active_email_theme_slug_when_application_is_not_present()
    {
        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\Models\Application\Group */
        $group2 = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id, $group2->id]);

        Auth::login($user);

        $this->assertSame($group->activeEmailTheme->slug, getGroupSlug());
    }

    /** @test */
    public function should_have_mail_config_based_on_group_slug()
    {
        /** @var \App\Models\Application\Theme */
        $emailTheme = FactoryHelpers::factory('themes')->create([
            'mail_config' => 'mail.testing',
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($emailTheme);

        $theme = Theme::firstWhere('slug', getGroupSlug(['application' => $application]));

        $this->assertEquals('mail.testing', $theme->mail_config);
        $this->assertSame($this->mailConfig, config($theme->mail_config));
    }

    /** @test */
    public function should_have_empty_mail_config_based_on_group_slug_when_mail_config_string_is_not_yet_configured()
    {
        /** @var \App\Models\Application\Theme */
        $emailTheme = FactoryHelpers::factory('themes')->create([
            'mail_config' => 'mail.ImAnInvalidConfigString',
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($emailTheme);

        $theme = Theme::firstWhere('slug', getGroupSlug(['application' => $application]));

        $this->assertSame('mail.ImAnInvalidConfigString', $theme->mail_config);
        $this->assertNull(config($theme->mail_config));
    }

    /** @test */
    public function should_have_mail_config_from_prioritised_application_group_slug_when_authenticated_user_and_application_are_present()
    {
        /** @var \App\Models\Application\Theme */
        $appEmailTheme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
            'mail_config' => 'mail.testing',
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($appEmailTheme);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $theme = Theme::firstWhere('slug', getGroupSlug(['application' => $application]));

        $this->assertSame('mail.testing', $theme->mail_config);
        $this->assertSame($this->mailConfig, config($theme->mail_config));
    }

    /** @test */
    public function should_have_mail_config_from_authenticated_users_first_group_active_email_theme_slug_when_application_is_not_present()
    {
        /** @var \App\Models\Application\Theme */
        $theme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
            'mail_config' => 'mail.testing',
        ]);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->create();
        $group->activeEmailTheme()->associate($theme)->save();

        /** @var \App\Models\Application\Group */
        $group2 = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id, $group2->id]);

        Auth::login($user);

        $theme = Theme::firstWhere('slug', getGroupSlug());

        $this->assertSame('mail.testing', $theme->mail_config);
        $this->assertSame($this->mailConfig, config($theme->mail_config));
    }

    /** @test */
    public function should_use_mail_config_from_authenticated_users_first_group_active_email_theme_slug_when_application_is_not_present()
    {
        Mail::fake();

        /** @var \App\Models\Application\Theme */
        $theme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
            'mail_config' => 'mail.testing',
        ]);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->create();
        $group->activeEmailTheme()->associate($theme)->save();

        /** @var \App\Models\Application\Group */
        $group2 = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id, $group2->id]);

        Auth::login($user);

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => [
                'url' => 'testurl',
            ],
            'to' => 'testto@nodifi.com.au',
            'template' => 'emails.templates.users.welcome',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($theme) {
            $mail->build();

            $this->assertSame($this->mailConfig, $mail->emailConfig);

            return $mail->hasFrom('testing.sender@nodifi.test', 'Testing Sender');
        });
    }

    /** @test */
    public function should_use_mail_config_from_prioritised_application_group_slug_when_authenticated_user_and_application_are_present()
    {
        Mail::fake();

        /** @var \App\Models\Application\Theme */
        $appEmailTheme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
            'mail_config' => 'mail.testing',
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($appEmailTheme);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => [
                'url' => 'testurl',
            ],
            'to' => 'testto@nodifi.com.au',
            'template' => 'emails.templates.users.welcome',
            'application' => $application,
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            $mail->build();

            $this->assertSame($this->mailConfig, $mail->emailConfig);

            return $mail->hasFrom('testing.sender@nodifi.test', 'Testing Sender');
        });
    }

    /** @test */
    public function should_use_default_mail_config_when_application_does_not_have_email_theme_in_group()
    {
        Mail::fake();

        config([
            'mail.from.nodifi.address' => 'nodifi@nodifi.test',
            'mail.from.nodifi.name' => 'Nodifi Testing',
        ]);

        /** @var \App\Models\Application\Theme */
        $appEmailTheme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($appEmailTheme);

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        Auth::login($user);

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => [
                'url' => 'testurl',
            ],
            'to' => 'testto@nodifi.com.au',
            'template' => 'emails.templates.users.welcome',
            'application' => $application,
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            $mail->build();

            return $mail->hasFrom('nodifi@nodifi.test', 'Nodifi Testing');
        });
    }

    /** @test */
    public function should_use_default_mail_config_when_authenticated_user_does_not_have_active_email_theme_slug_in_first_group()
    {
        Mail::fake();

        config([
            'mail.from.nodifi.address' => 'nodifi@nodifi.test',
            'mail.from.nodifi.name' => 'Nodifi Testing',
        ]);

        /** @var \App\Models\Application\Theme */
        $theme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
        ]);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->create();
        $group->activeEmailTheme()->associate($theme)->save();

        /** @var \App\Models\Application\Group */
        $group2 = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id, $group2->id]);

        Auth::login($user);

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => [
                'url' => 'testurl',
            ],
            'to' => 'testto@nodifi.com.au',
            'template' => 'emails.templates.users.welcome',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            $mail->build();

            return $mail->hasFrom('nodifi@nodifi.test', 'Nodifi Testing');
        });
    }
}
