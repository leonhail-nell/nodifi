<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\IDR;
use App\Models\Application\Application;
use App\Models\Salesforce\Account;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class ValidCreditLicenseController extends Controller
{
    public function __invoke(Application $application)
    {
        try {
            $relationship = Relationship::firstWhere('Nodifi_Username__c', $application->owner?->username);
            $partner = Partner::find($relationship?->Partner__c);
            $licensee = Partner::find($partner->Licensee__c);
            $account = Account::findOrFail($relationship->Associated_Account__c);
            $acl = ACL::fromPartner($licensee);
            $idr = IDR::fromPartner($partner);

            $creditRepresentitive = match (true) {
                $relationship->isEmployee() => CreditRepresentitive::fromPartner($partner, $licensee),
                default => CreditRepresentitive::fromRelationship($relationship, $account),
            };

            throw_if(is_null($relationship) || is_null($partner) || is_null($licensee) || is_null($acl) || is_null($idr) || is_null($creditRepresentitive), new Exception());

            return response()->json(['message' => 'Valid credit license details'], Response::HTTP_OK);

        } catch (Throwable $e) {
            Log::error('Incomplete Broker Credit License', [
                'application' => $application->guid,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Credit license not configured.'], Response::HTTP_BAD_REQUEST);
        }
    }
}
