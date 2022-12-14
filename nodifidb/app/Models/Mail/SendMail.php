<?php

namespace App\Models\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = $this->data;

        if (isset($data->attachment) && ! empty($data->attachment)) {
            foreach ($data->attachment as $filePath) {
                $this->attach(storage_path($filePath));
            }
        }

        $body = $data->body;

        //get sender according to tenant
        $domain = tenant()->domains;
        $tenant = explode('.', array_pop($domain))[0];

        if (in_array($tenant, ['loanmarket', 'fast', 'plan', 'choice', 'byob'])) {
            $tenant = 'nodifi';
        }

        $from = config('mail.from.'.$tenant.'.address');
        $from_name = config('mail.from.'.$tenant.'.name');

        return  $this->from($from, $from_name)
        ->view($data->template, compact('body'))
        ->subject($data->subject);
    }
}
