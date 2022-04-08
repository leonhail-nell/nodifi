<?php

namespace Tests\Feature;

use App\Http\Controllers\EmailController;
use App\Models\Mail\SendMail;
use App\Traits\EmailData;
use Illuminate\Support\Str;
use Mail;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class SendEmailTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    /** @test */
    public function it_can_send_an_email()
    {
        $data = (object) [
            'subject' => 'This is the subject',
            'body' => 'This is the body',
            'to' => 'chris.sims@nodifi.com.au',
            'cc' => 'dave.longbottom@nodifi.com.au',
            'bcc' => 'michael.dyrynda@nodifi.com.au',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->data->active_theme === 'WIP'
                && $mail->data->subject === 'This is the subject'
                && $mail->data->body === 'This is the body'
                && $mail->data->active_theme === 'WIP'
                && $mail->hasTo('chris.sims@nodifi.com.au')
                && $mail->hasCc('dave.longbottom@nodifi.com.au')
                && $mail->hasBcc('michael.dyrynda@nodifi.com.au');
        });
    }

    /** @test */
    public function it_can_send_an_email_without_cc()
    {
        $data = (object) [
            'subject' => 'This is the subject',
            'body' => 'This is the body',
            'to' => 'chris.sims@nodifi.com.au',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->data->active_theme === 'WIP'
                && $mail->data->subject === 'This is the subject'
                && $mail->data->body === 'This is the body'
                && $mail->hasTo('chris.sims@nodifi.com.au')
                && empty($mail->cc)
                && $mail->data->active_theme === 'WIP';
        });
    }

    /** @test */
    public function it_can_send_an_email_without_bcc()
    {
        $data = (object) [
            'subject' => 'This is the subject',
            'body' => 'This is the body',
            'to' => 'chris.sims@nodifi.com.au',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->data->active_theme === 'WIP'
                && $mail->data->subject === 'This is the subject'
                && $mail->data->body === 'This is the body'
                && $mail->hasTo('chris.sims@nodifi.com.au')
                && empty($mail->bcc)
                && $mail->data->active_theme === 'WIP';
        });
    }

    /** @test */
    public function it_sends_correct_welcome_email()
    {
        $data = (new EmailSender)('welcomeUsers', 'michael.dyrynda@nodifi.com.au');

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->hasTo('michael.dyrynda@nodifi.com.au')
                && $mail->data->template === 'emails/templates/users/welcome'
                && $mail->data->subject === 'Welcome!'
                && $mail->data->body['tenant'] === 'Nodifi'
                && $mail->data->body['url'] === 'https://nodifi.1nodifi.cloud';
        });
    }

    /** @test */
    public function it_sends_correct_error_file_note_email()
    {
        $data = (object) [
            'to' => ['salessupport@nodifi.com.au', 'salesforcesupport@nodifi.com.au'],
            'subject' => 'A fild note error appears',
            'body' => (new EmailSender)->getErrorFileNoteBody((object) [
                'Id' => 'sfFileNoteId',
                'Lead__c' => 'leadId',
                'Body__c' => 'file note body',
                'IsPublic__c' => true,
                'PathNotes__c' => true,
                'Application_Id' => 'applicationId',
            ]),
            'template' => 'emails/templates/bits/error-file-note',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->hasTo(['salessupport@nodifi.com.au', 'salesforcesupport@nodifi.com.au'])
                && $mail->data->body['file-note-body'] === 'file note body'
                && $mail->data->body['sf-lead-id'] === 'leadId'
                && $mail->data->body['application-id'] === 'applicationId'
                && $mail->data->body['tenant'] === 'nodifi'
                && $mail->data->template === 'emails/templates/bits/error-file-note';
        });
    }

    /** @test */
    public function it_sends_correct_forgot_password_user_email()
    {
        $user = FactoryHelpers::factory('users')->make();

        $data = (object) [
            'to' => $user->email,
            'subject' => 'Password Setup',
            'body' => (new EmailSender)->getForgotPasswordUserEmailBody((object) [
                'token' => 'reset-token',
                'user' => $user,
                'url' => 'https://resetpasswo.rd',
            ]),
            'template' => 'emails/templates/bits/forgot-password',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user) {
            return $mail->hasTo($user->email)
                && $mail->data->subject === 'Password Setup'
                && $mail->data->body['token'] === 'reset-token'
                && $mail->data->body['reset-url'] === 'https://resetpasswo.rd'
                && $mail->data->body['tenant'] === 'Nodifi'
                && $mail->data->body['user-details']['username'] === $user->username
                && $mail->data->body['user-details']['email'] === $user->email;
        });
    }

    /** @test */
    public function it_sends_correct_applicant_invite_email()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->make();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->make();

        $data = (object) [
            'to' => $user->email,
            'bcc' => 'websupport@nodifi.com.au',
            'subject' => 'Welcome to testing',
            'body' => (new EmailSender)->getInviteApplicantEmailBody((object) [
                'application' => $application,
                'user' => $user,
            ]),
            'template' => 'emails/templates/users/applicant/invite-to-edit',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user, $application) {
            return $mail->hasTo($user->email)
                && $mail->hasBcc('websupport@nodifi.com.au')
                && ! is_null($mail->data->body['token'])
                && $mail->data->body['guid'] === $application->guid
                && $mail->data->body['tenant'] === 'Nodifi'
                && $mail->data->body['applicant-details']['email'] === $user->email
                && $mail->data->body['applicant-details']['username'] === $user->username;
        });
    }

    /** @test */
    public function it_sends_correct_flow_completed_by_applicant_email()
    {
        /** @var \App\User $applicant */
        $applicant = FactoryHelpers::factory('users')->make();

        /** $var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->make();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->make();

        $data = (object) [
            'to' => 'michael.dyrynda@nodifi.com.au',
            'subject' => 'App form complete',
            'body' => (new EmailSender)->getFlowCompletedByApplicantBody($application, $applicant, $person),
            'template' => 'emails/templates/users/staff/flow-completed-by-applicant',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application, $applicant, $person) {
            return $mail->hasTo('michael.dyrynda@nodifi.com.au')
                && $mail->data->body['tenant'] === 'Nodifi'
                && $mail->data->body['applicant']['name'] === "{$person->first_name} {$person->middle_name} {$person->last_name}"
                && $mail->data->body['applicant']['username'] === $applicant->username
                && $mail->data->body['applicant']['email'] === $applicant->email
                && Str::endsWith($mail->data->body['url'], $application->guid);
        });
    }

    /** @test */
    public function it_sends_correct_flow_completed_by_guest_applicant_email()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->make();

        $data = (object) [
            'to' => 'michael.dyrynda@nodifi.com.au',
            'subject' => 'App form complete',
            'body' => (new EmailSender)->getFlowCompletedByApplicantBody($application, null, null),
            'template' => 'emails/templates/users/staff/flow-completed-by-applicant',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
            return $mail->hasTo('michael.dyrynda@nodifi.com.au')
                && $mail->data->body['tenant'] === 'Nodifi'
                && $mail->data->body['applicant']['name'] === 'Guest User'
                && $mail->data->body['applicant']['username'] === 'N/A'
                && $mail->data->body['applicant']['email'] === 'N/A'
                && Str::endsWith($mail->data->body['url'], $application->guid);
        });
    }

    /** @test */
    public function it_sends_correct_sf_error_email()
    {
        $data = (object) [
            'to' => ['salessupport@nodifi.com.au', 'salesforcesupport@nodifi.com.au'],
            'bcc' => 'websupport@nodifi.com.au',
            'subject' => 'Testing - Create - Salesforce Data Error',
            'body' => EmailSender::getErrorPushtoSF((object) [
                'record' => 'create-error',
                'message' => 'error creating',
                'objectAPI' => 'object api',
                'statusCode' => '400',
            ]),
            'template' => 'emails/templates/bits/error-sf-push',
        ];

        (new EmailController($data))->sendMail();

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->hasTo(['salessupport@nodifi.com.au', 'salesforcesupport@nodifi.com.au'])
                && $mail->hasBcc('websupport@nodifi.com.au')
                && $mail->data->body['application-id'] === 'create-error'
                && $mail->data->body['sf-error-message'] === 'error creating'
                && $mail->data->body['sf-object'] === 'object api'
                && $mail->data->body['tenant'] === 'nodifi';
        });
    }

    public function emailDataProvider(): iterable
    {
        yield 'getregisteredUserEmailBody' => ['getregisteredUserEmailBody'];
        yield 'getsubmittedAppEmailBody' => ['getsubmittedAppEmailBody'];
    }
}

class EmailSender
{
    use EmailData;

    public function __invoke($template, $args)
    {
        return (object) $this->getEmailData($template, $args);
    }
}
