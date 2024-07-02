<?php

namespace App\Models\Salesforce;

use App\Models\Application\Application;

class Relationship extends Model
{
    protected static string $table = 'Relationship__c';

    public static function findByNodifiUsername(string $username): ?self
    {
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
