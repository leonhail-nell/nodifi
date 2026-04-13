<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Actions\Applications\Templates\CreateBusinessApplication;
use App\Actions\Applications\Templates\CreateCommercialLendingApplication;
use App\Actions\Applications\Templates\CreateCommercialPartnershipApplication;
use App\Actions\Applications\Templates\CreateCommercialPaygChattelMortgageApplication;
use App\Actions\Applications\Templates\CreateCommercialSoleTraderApplication;
use App\Actions\Applications\Templates\CreateCommercialTrustCompanyTrusteeApplication;
use App\Actions\Applications\Templates\CreateCommercialTrustIndividualTrusteeApplication;
use App\Actions\Applications\Templates\CreateConsumerIndividualApplication;
use App\Actions\Applications\Templates\CreateConsumerIndividualNonBorrowingSpouseApplication;
use App\Actions\Applications\Templates\CreateConsumerJointApplication;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationType;

class CreateApplicationTemplate
{
    public function __construct(
        private CreateConsumerIndividualApplication $createConsumerIndividualApplication,
        private CreateConsumerJointApplication $createConsumerJointApplication,
        private CreateConsumerIndividualNonBorrowingSpouseApplication $createConsumerIndividualNonBorrowingSpouseApplication,
        private CreateBusinessApplication $createCommercialCompanyApplication,
        private CreateCommercialPartnershipApplication $createCommercialPartnershipApplication,
        private CreateCommercialPaygChattelMortgageApplication $createCommercialPaygChattelMortgageApplication,
        private CreateCommercialSoleTraderApplication $createCommercialSoleTraderApplication,
        private CreateCommercialTrustCompanyTrusteeApplication $createCommercialTrustCompanyTrusteeApplication,
        private CreateCommercialTrustIndividualTrusteeApplication $createCommercialTrustIndividualTrusteeApplication,
        private CreateCommercialLendingApplication $createCommercialLendingApplication,
    ) {}

    public function __invoke(
        CreateApplicationTemplateRequest $request,
    ): Application {
        return match (ApplicationType::from($request->input('template'))) {
            ApplicationType::consumerIndividual() => $this->createConsumerIndividualApplication->__invoke($request),
            ApplicationType::consumerJoint() => $this->createConsumerJointApplication->__invoke($request),
            ApplicationType::consumerIndividualNonBorrowingSpouse() => $this->createConsumerIndividualNonBorrowingSpouseApplication->__invoke($request),
            ApplicationType::commercialCompany() => $this->createCommercialCompanyApplication->__invoke($request->input('group_id'), $request->input('owner_user_id')),
            ApplicationType::commercialPartnership() => $this->createCommercialPartnershipApplication->__invoke($request),
            ApplicationType::commercialPAYGChattelMortgage() => $this->createCommercialPaygChattelMortgageApplication->__invoke($request),
            ApplicationType::commercialSoleTrader() => $this->createCommercialSoleTraderApplication->__invoke($request->input('group_id'), $request->input('owner_user_id')),
            ApplicationType::commercialTrustCompanyTrustee() => $this->createCommercialTrustCompanyTrusteeApplication->__invoke($request),
            ApplicationType::commercialTrustIndividualTrustee() => $this->createCommercialTrustIndividualTrusteeApplication->__invoke($request),
            ApplicationType::commercialLending() => $this->createCommercialLendingApplication->__invoke($request->input('group_id'), $request->input('owner_user_id')),
        };
    }
}
