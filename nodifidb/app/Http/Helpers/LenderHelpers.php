<?php

namespace App\Http\Helpers;

use Illuminate\Support\Collection;
use App\Models\Application\Term;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Http\Controllers\EmailController;

class LenderHelpers
{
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
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\\'.$lender.'\enum.php' : self::CONFIG_PATH_LINUX.'/'.$lender.'/enum.php';
        $enumMapList = include base_path($path);

        return $enumMapList;
    }

    public static function getCommittedTermSlugs(Application $application, string $slug): ?Collection
    {
        $commitment = $application->commitments()->termsForGroup($slug);

        return $commitment->terms->pluck('slug');
    }

    public static function getApplicationURL(Application $application)
    {
        $flowStatus = $application->flowStatuses()->latest()->first();

        // https://medezi.nodificloud.com/medezi/flows/lender-submission-plenti-2/2/2510543e-baf6-0ffb-62aa-ed347f01f325

        return getNodifiCloudUrl("{$application->group->slug}/flows/{$flowStatus->flow->slug}/{$flowStatus->current_step}/{$application->guid}");
    }

    public static function sendErrorEmailNotif($data, $lenderName)
    {
        $nodifiURL = self::getApplicationURL($data['application']);

        $emailData = [
                'to' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au', 'chris.sims@nodifi.com.au'],
                // 'cc' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au'],
                'subject' => ucfirst(config('app.env')).' - '.$lenderName.' Internal Error',
                'body' =>  ['url' => $nodifiURL, 'application-id' => $data['application']->id, 'api-endpoint' => $data['api-endpoint'], 'error-message' => $data['error-message'], 'request-payload' => $data['request-payload']],
                'template' => 'emails/templates/bits/error-lender-api',
            ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
    }
}
