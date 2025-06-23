<?php

namespace App\Models\Salesforce;

use App\Models\Application\Application;

/**
 * @property-read mixed|null $Contact_Name__c
 * @property-read mixed|null $Contractor_ABN__c
 * @property-read mixed|null $ACR_Number__c
 * @property-read mixed|null $Contact_Mobile1__c
 * @property-read mixed|null $Contact_Email1__c
 * @property-read mixed|null $Partner__c
 */
class Relationship extends Model
{
    protected static string $table = 'Relationship__c';

    public static function findByNodifiUsername(?string $username): ?self
    {
        if (blank($username)) {
            return null;
        }

        $data = app('forrest.levin')->query(sprintf("SELECT Id FROM %s WHERE Nodifi_Username__c = '%s'", static::$table, $username));

        if (empty($data) || $data['totalSize'] !== 1) {
            return null;
        }

        return static::find($data['records'][0]['Id']);
    }

    public static function forApplication(Application $application): ?self
    {
        return self::findByNodifiUsername($application->loan_writer->username);
    }

    public function isEmployee(): bool
    {
        return $this->attributes['Credit_Rep_or_Employee__c'] === CreditRepOrEmployee::Employee->value;
    }

    public function isCreditRepresentitive(): bool
    {
        return $this->attributes['Credit_Rep_or_Employee__c'] === CreditRepOrEmployee::CreditRepresentative->value;
    }
}
