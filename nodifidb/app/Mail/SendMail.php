<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public array $emailConfig;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data, ?array $emailConfig = [])
    {
        $this->data = $data;
        $this->emailConfig = $emailConfig ?? [];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        collect($this->data->attachment ?? [])
            ->each(fn (string $path) => $this->attach(storage_path($path)));

        return $this
            ->from(...$this->configureSender())
            ->view($this->data->template, [
                'body' => $this->data->body,
            ])
            ->subject($this->data->subject);
    }

    private function configureSender()
    {
        $emailConfigFromAddress = $this->emailConfig['from']['address'] ?? null;
        $emailConfigFromName = $this->emailConfig['from']['name'] ?? null;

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
