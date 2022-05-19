<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self abbreviation()
 * @method static self amalgamation()
 * @method static self amalgamationEvidence()
 * @method static self changeIncorporatedName()
 * @method static self deedPoll()
 * @method static self errorInRegister()
 * @method static self legislativeChangeCompany()
 * @method static self legislativeChangeCompanyEvidence()
 * @method static self legislativeChangeNonCompany()
 * @method static self legislativeChangeNonCompanyEvidence()
 * @method static self marriage()
 * @method static self mergerOrTakeover()
 * @method static self mergerOrTakeoverEvidence()
 * @method static self newName()
 * @method static self resumptionOfMaidenName()
 * @method static self saleOrTransfer()
 * @method static self saleOrTransferEvidence()
 *
 * @method static bool isAbbreviation(int|string $value = null)
 * @method static bool isAmalgamation(int|string $value = null)
 * @method static bool isAmalgamationEvidence(int|string $value = null)
 * @method static bool isChangeIncorporatedName(int|string $value = null)
 * @method static bool isDeedPoll(int|string $value = null)
 * @method static bool isErrorInRegister(int|string $value = null)
 * @method static bool isLegislativeChangeCompany(int|string $value = null)
 * @method static bool isLegislativeChangeCompanyEvidence(int|string $value = null)
 * @method static bool isLegislativeChangeNonCompany(int|string $value = null)
 * @method static bool isLegislativeChangeNonCompanyEvidence(int|string $value = null)
 * @method static bool isMarriage(int|string $value = null)
 * @method static bool isMergerOrTakeover(int|string $value = null)
 * @method static bool isMergerOrTakeoverEvidence(int|string $value = null)
 * @method static bool isNewName(int|string $value = null)
 * @method static bool isResumptionOfMaidenName(int|string $value = null)
 * @method static bool isSaleOrTransfer(int|string $value = null)
 * @method static bool isSaleOrTransferEvidence(int|string $value = null)
 */
class ReasonForDifferentName extends Enum
{
    protected static function values(): array
    {
        return [
            'abbreviation' => 'Abbreviation',
            'amalgamation' => 'Amalgamation',
            'amalgamationEvidence' => 'Amalgamation Evidence',
            'changeIncorporatedName' => 'Change Incorporated Name',
            'deedPoll' => 'Deed Poll',
            'errorInRegister' => 'Error in Register',
            'legislativeChangeCompany' => 'Legislative Change Company',
            'legislativeChangeCompanyEvidence' => 'Legislative Change Company Evidence',
            'legislativeChangeNonCompany' => 'Legislative Change Non Company',
            'legislativeChangeNonCompanyEvidence' => 'Legislative Change Non Company Evidence',
            'marriage' => 'Marriage',
            'mergerOrTakeover' => 'Merger or Takeover',
            'mergerOrTakeoverEvidence' => 'Merger or Takeover Evidence',
            'newName' => 'New Name',
            'resumptionOfMaidenName' => 'Resumption of Maiden Name',
            'saleOrTransfer' => 'Sale or Transfer',
            'saleOrTransferEvidence' => 'Sale or Transfer Evidence',
        ];
    }
}
