<?php

namespace App\Http\Helpers;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Term;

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

    public static function getTermSlugsValues($lender)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\\'.$lender.'\term.php' : self::CONFIG_PATH_LINUX.'/'.$lender.'/term.php';
        $termMapList = include base_path($path);

        return $termMapList;
    }

    public static function getTermsPerLender($lender)
    {
        $terms = Term::all();
        $lenderTerms = [];

        foreach ($terms as $key => $term) {
            $termGroup = $term->termGroups;

            foreach ($termGroup as $key => $tg) {
                if (isset($tg->slug) && (strpos($tg->slug, strtolower($lender)) !== false)) {
                    $lenderTerms[] = $term->slug;
                }
            }
        }

        return $lenderTerms;
    }

    public static function getCommitedTermPerLender($commitments, $lenderTerms)
    {
        if (! empty($commitments)) {
            foreach ($commitments as $key => $commitment) {
                $terms = $commitment->terms;

                if (! empty($terms)) {
                    foreach ($terms as $key => $t) {
                        if (in_array($t->slug, $lenderTerms)) {
                            $termList[] = $t->slug;
                        }
                    }

                    return $termList ?? [];
                }
            }
        }
    }

    public static function getCommitment($commitedTerms, $termSlug)
    {
        if (in_array($termSlug, $commitedTerms)) {
            return true;
        }

        return false;
    }

    public static function getApplicationURL($application)
    {
        $guid = $application->guid;
        $flowsStatuses = $application->flowStatuses;

        foreach ($flowsStatuses as $key => $flowStatus) {
            if (strpos($flowStatus->flow->slug, 'b2b') !== false) {
                $flow = $flowStatus->flow->slug;
                $step = $flowStatus->current_step;
            }
        }

        return getNodifiCloudUrl().'/'.'nodifi/flows/'.$flow.'/'.$step.'/'.$guid;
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
