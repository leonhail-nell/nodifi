<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use App\Models\Application\Theme;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public $data;

    protected array $mailConfig;

    protected ?array $themeConfig;

    protected ?Theme $theme;

    public function __construct($data)
    {
        $this->theme = Theme::firstWhere('slug', getGroupSlug($data));
        $this->themeConfig = config($this->theme->mail_config ?? '');
        $this->data = $data;
    }

    public function sendMail()
    {
        if (empty($this->data) || ! config('mail.enabled')) {
            return;
        }

        $this->configureMail($this->themeConfig);

        Mail::to($this->data->to)
            ->cc($this->data->cc ?? [])
            ->bcc($this->data->bcc ?? [])
            ->send(new SendMail($this->data, $this->themeConfig));

        // Restore mail config in case subsequent mail is sent in this request
        $this->restoreMailConfig();

        // check for failures
        if (count(Mail::failures()) > 0) {
            Log::info('sendMail Error.', ['data' => $this->data]);
        }
    }

    private function configureMail(?array $config): void
    {
        if (empty($config)) {
            return;
        }

        $this->mailConfig = config('mail');

        config([
            'mail.host' => $config['host'],
            'mail.port' => $config['port'],
            'mail.encryption' => $config['encryption'],
            'mail.username' => $config['username'],
            'mail.password' => $config['password'],
        ]);
    }

    private function restoreMailConfig(): void
    {
        if (! isset($this->mailConfig)) {
            return;
        }

        $this->configureMail($this->mailConfig);

        unset($this->mailConfig);
    }
}
