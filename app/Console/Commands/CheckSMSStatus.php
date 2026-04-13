<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application\Application;
use App\Models\Application\SmsMessage;
use App\SMS\Data\SaloonResponses\SmsMagicStatus;
use App\SMS\SMSMagic;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sms:check-status {applicationId?}')]
#[Description('Polls the SMS Magic API for the status of a pending SMS message')]
final class CheckSMSStatus extends Command
{
    public function __construct(
        private readonly SMSMagic $smsMagic,
    ) {
        parent::__construct();
    }

    public function handle(): void
    {
        $application = Application::find($this->argument('applicationId'));

        if (filled($application)) {
            $this->info('Checking SMS status for specific application: '.$application->id);

            $this->retrieveSmsMagicStatus(
                ids: $application->smsMessages()
                    ->sending()
                    ->pluck('external_id')
                    ->all()
            );

            return;
        }

        $this->retrieveSmsMagicStatus(
            SmsMessage::sending()
                ->pluck('external_id')
                ->all()
        );
    }

    private function retrieveSmsMagicStatus(array $ids): void
    {
        if (empty($ids)) {
            $this->info('No pending SMS messages found.');

            return;
        }

        $statusData = $this->smsMagic->checkStatus($ids);

        $statusData->each(function (SmsMagicStatus $smsResponse) {
            $smsMessage = SmsMessage::firstWhere('external_id', $smsResponse->id);

            if (filled($smsMessage)) {
                $smsMessage->update([
                    'status' => $smsResponse->smsStatus()->value,
                    'delivered_on' => $smsResponse->deliveredDateTime(),
                ]);
            }
        });
    }
}
