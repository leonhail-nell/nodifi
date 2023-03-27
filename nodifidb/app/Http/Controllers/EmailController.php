<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use App\Models\Application\Theme;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EmailController extends Controller
{
    public $data;

    protected array $mailConfig = [];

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

        try {
            Mail::to($this->data->to)
                ->cc($this->data->cc ?? [])
                ->bcc($this->data->bcc ?? [])
                ->send(new SendMail($this->data, $this->themeConfig));
        } catch (TransportExceptionInterface $e) {
            Log::error('Failed to send email', [
                'debug' => $e->getDebug(),
            ]);
        }

        // Restore mail config in case subsequent mail is sent in this request
        $this->restoreMailConfig();
    }

    private function configureMail(?array $config): void
    {
        if (empty($config)) {
            return;
        }

        $this->mailConfig = config('mail.mailers.smtp');

        tap(Arr::get($config, 'mailers.smtp') ?: [], function (array $config) {
            config([
                'mail.mailers.smtp.transport' => $config['transport'] ?? 'smtp',
                'mail.mailers.smtp.host' => $config['host'] ?? null,
                'mail.mailers.smtp.port' => $config['port'] ?? null,
                'mail.mailers.smtp.encryption' => $config['encryption'] ?? null,
                'mail.mailers.smtp.username' => $config['username'] ?? null,
                'mail.mailers.smtp.password' => $config['password'] ?? null,
                'mail.mailers.smtp.timeout' => $config['timeout'] ?? null,
                'mail.mailers.smtp.auth_mode' => $config['auth_mode'] ?? null,
            ]);
        });
    }

    private function restoreMailConfig(): void
    {
        $this->configureMail($this->mailConfig);

        $this->mailConfig = [];
    }
}
