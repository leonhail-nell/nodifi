<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Models\Application as Models;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;

class UploadPrivacyFromUrlToBox extends UploadUrlToBox
{
    public function __construct(
        protected Models\Application $application,
        protected string $url,
        protected string $filename,
    ) {
        if (is_null($application->box)) {
            info('Box resource does not exist. Releasing.', [
                'application' => $application->id,
            ]);

            $this->release(10);

            return;
        }

        parent::__construct($application, $url, $filename);
    }

    public function handle(Box $box): ?File
    {
        $file = parent::handle($box);

        if (is_null($file)) {
            info('Could not upload `{filename}` to `{destination}`', [
                'application' => $this->application->id,
                'filename' => $this->filename,
                'destination' => $this->application->box?->folder,
            ]);

            return null;
        }

        /** @var Person */
        $applicant = $this->application->primaryApplicant();

        $applicant->privacyDisclosures()->create([
            'application_id' => $this->application->id,
            'loan_writer_id' => $this->application->loan_writer?->id,
            'document_id' => $file->id,
            'first_name' => $applicant->first_name,
            'middle_name' => $applicant->middle_name,
            'last_name' => $applicant->last_name,
            'phone' => $applicant->mobile_phone ?: $applicant->other_phone,
            'email' => $applicant->email,
            'sent_at' => Date::now(),
            'signed_at' => Date::now(),
        ]);

        return $file;
    }
}
