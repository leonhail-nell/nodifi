<?php

namespace App\Http\Helpers;

use App\Http\Controllers\EmailController;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Traits\EmailData;
use Illuminate\Support\Collection;

class LenderHelpers
{
    use EmailData;

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders';

    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders';

    public static function aux($resource, $type)
    {
        if ($resource->isNotEmpty()) {
            foreach ($resource as $key => $aux) {
                if ($aux->type == $type) {
                    return $aux;
                }
            }
        }
    }

    public static function getEnumValues($lender)
    {
        $enumMapList = [];
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\\'.$lender.'\enum.php' : self::CONFIG_PATH_LINUX.'/'.$lender.'/enum.php';

        if (file_exists($path)) {
            $enumMapList = include base_path($path);
        }

        return $enumMapList;
    }

    public static function getCommitmentTerms(Collection $committedTerms, array $termSlugs): array
    {
        return collect($termSlugs)->map(fn (string $slug) => $committedTerms->contains($slug))->toArray();
    }

    public static function getApplicationURL(Application $application)
    {
        if (is_null($flowStatus = $application->flowStatuses->sortByDesc('created_at')->first())) {
            return;
        }

        // https://medezi.nodificloud.com/medezi/flows/lender-submission-plenti-2/2/2510543e-baf6-0ffb-62aa-ed347f01f325

        $flowSlug = self::getBaseFlowSlug($flowStatus->flow->slug);

        return getNodifiCloudUrl("{$application->group->slug}/flows/{$flowSlug}/{$flowStatus->current_step}/{$application->guid}");
    }

    public static function getBaseFlowSlug(string $flowSlug): ?string
    {
        return collect(config('nodifi-api-service-init-data.flow_group'))->search(fn ($slugs) => in_array($flowSlug, $slugs)) ?: null;
    }

    public static function sendErrorEmailNotif(array $data, string $lender)
    {
        $nodifiURL = self::getApplicationURL($data['application']);

        $emailData = [
            'to' => array_merge(
                config('mail.to.web_dev_support.address'),
                config('mail.to.product_owner.address'),
                config('mail.to.sales_support.address')
            ),
            'subject' => ucfirst(config('app.env')).' - Lender Submission Error',
            'body' => [
                'url' => $nodifiURL,
                'application-id' => data_get($data, 'application.guid'),
                'api-endpoint' => $data['api-endpoint'],
                'error-message' => $data['error-message'],
                'trace-id' => $data['trace'],
                'lender' => $lender,
            ],
            'template' => 'emails/templates/bits/error-lender-api',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
    }
}
