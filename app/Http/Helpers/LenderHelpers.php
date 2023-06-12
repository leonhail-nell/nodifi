<?php

namespace App\Http\Helpers;

use App\Http\Controllers\EmailController;
use App\Models\Application\Application;
use App\Traits\EmailData;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class LenderHelpers
{
    use EmailData;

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
        $path = resource_path('files/lookup/lenders/'.$lender.'/enum.php');

        return file_exists($path) ? include $path : [];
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
                Arr::wrap(config('mail.to.web_dev_support.address')),
                Arr::wrap(config('mail.to.product_owner.address')),
                Arr::wrap(config('mail.to.sales_support.address'))
            ),
            'subject' => ucfirst(config('app.env')).' - Lender Submission Error',
            'body' => [
                'url' => $nodifiURL,
                'application-id' => data_get($data, 'application.guid'),
                'api-endpoint' => $data['api-endpoint'],
                'error-message' => $data['error-message'],
                'lender' => $lender,
            ],
            'template' => 'emails/templates/bits/error-lender-api',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
    }
}
