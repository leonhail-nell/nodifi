<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $data,
        public ?array $emailConfig = [],
    ) {
    }

    public function build()
    {
        collect($this->data->attachment ?? [])
            ->each(fn (string $path) => $this->attachFromStorage($path));

        return $this
            ->from(...$this->configureSender())
            ->view($this->data->template, [
                'body' => $this->data->body,
            ])
            ->subject($this->data->subject);
    }

    private function configureSender()
    {
        $emailConfigFromAddress = $this->emailConfig['mailers']['smtp']['from']['address'] ?? null;
        $emailConfigFromName = $this->emailConfig['mailers']['smtp']['from']['name'] ?? null;

        if ($emailConfigFromAddress && $emailConfigFromName) {
            return [
                $emailConfigFromAddress,
                $emailConfigFromName,
            ];
        }

        $tenant = in_array($tenant = getCurrentTenantSubDomain(), [
            'fast',
            'plan',
            'choice',
            'byob',
        ]) ? 'nodifi' : $tenant;

        return [
            config("mail.from.{$tenant}.address"),
            config("mail.from.{$tenant}.name"),
        ];
    }
}
