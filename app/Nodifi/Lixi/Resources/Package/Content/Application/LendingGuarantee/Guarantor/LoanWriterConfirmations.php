<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class LoanWriterConfirmations extends LixiDataTransferObject
{
    public ?YesNo $advisedDocumentsImminentIfSuccessful;

    public ?YesNo $advisedIdentificationProcessRequired;

    public ?YesNo $advisedInformationUsedInAssessment;

    public ?YesNo $advisedOfWithdrawalInstructions;

    public ?YesNo $completedStatementOfPosition;

    public ?YesNo $obtainedAgreementForJointStatementOfPosition;

    public ?YesNo $obtainedElectronicCommunicationConsent;

    public ?YesNo $obtainedSignedDeclaration;

    public ?YesNo $verifiedGuarantorIncome;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'advisedDocumentsImminentIfSuccessful' => YesNo::tryFrom(data_get($parameters, 'advisedDocumentsImminentIfSuccessful')),
            'advisedIdentificationProcessRequired' => YesNo::tryFrom(data_get($parameters, 'advisedIdentificationProcessRequired')),
            'advisedInformationUsedInAssessment' => YesNo::tryFrom(data_get($parameters, 'advisedInformationUsedInAssessment')),
            'advisedOfWithdrawalInstructions' => YesNo::tryFrom(data_get($parameters, 'advisedOfWithdrawalInstructions')),
            'completedStatementOfPosition' => YesNo::tryFrom(data_get($parameters, 'completedStatementOfPosition')),
            'obtainedAgreementForJointStatementOfPosition' => YesNo::tryFrom(data_get($parameters, 'obtainedAgreementForJointStatementOfPosition')),
            'obtainedElectronicCommunicationConsent' => YesNo::tryFrom(data_get($parameters, 'obtainedElectronicCommunicationConsent')),
            'obtainedSignedDeclaration' => YesNo::tryFrom(data_get($parameters, 'obtainedSignedDeclaration')),
            'verifiedGuarantorIncome' => YesNo::tryFrom(data_get($parameters, 'verifiedGuarantorIncome')),
        ]));
    }
}
