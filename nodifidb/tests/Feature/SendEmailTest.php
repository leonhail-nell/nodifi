<?php

namespace Tests\Feature;

use App\Http\Controllers\EmailController;
use App\Models\Mail\SendMail;
use Mail;
use Tests\TestCase;

class SendEmailTest extends TestCase
{
    /** @test */
    public function it_can_send_an_email()
    {
        Mail::fake();

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => 'This is the body',
            'to' => 'chris.sims@nodifi.com.au',
            'cc' => 'dave.longbottom@nodifi.com.au',
            'bcc' => 'michael.dyrynda@nodifi.com.au',
        ];

        tap(new EmailController($data), function (EmailController $controller) {
            $controller->sendMail();
        });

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
        Mail::fake();

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => 'This is the body',
            'to' => 'chris.sims@nodifi.com.au',
        ];

        tap(new EmailController($data), function (EmailController $controller) {
            $controller->sendMail();
        });

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->data->active_theme === 'WIP'
                && $mail->data->subject === 'This is the subject'
                && $mail->data->body === 'This is the body'
                && $mail->data->to === 'chris.sims@nodifi.com.au'
                && empty($mail->cc)
                && $mail->data->active_theme === 'WIP';
        });
    }

    /** @test */
    public function it_can_send_an_email_without_bcc()
    {
        Mail::fake();

        $data = (object) [
            'subject' => 'This is the subject',
            'body' => 'This is the body',
            'to' => 'chris.sims@nodifi.com.au',
        ];

        tap(new EmailController($data), function (EmailController $controller) {
            $controller->sendMail();
        });

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            dd($mail->cc, $mail->bcc, $mail->to);

            return $mail->data->active_theme === 'WIP'
                && $mail->data->subject === 'This is the subject'
                && $mail->data->body === 'This is the body'
                && $mail->data->to === 'chris.sims@nodifi.com.au'
                && empty($mail->bcc)
                && $mail->data->active_theme === 'WIP';
        });
    }
}
