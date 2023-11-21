<?php

namespace Database\Seeders\Flex\V1\Bits;

use App\Models\Flex\Layout;
use App\Models\Flex\Space;

class BaseData
{
    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE LAYOUTS ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const LAYOUTS = [
        ['name' => 'FullWidth1'],
        ['name' => 'LeftSideBar1'],
        ['name' => 'RightSideBar1'],
        ['name' => 'DualSideBar1'],
    ];

    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE SPACES ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const SPACES = [
        ['name' => 'Header'],
        ['name' => 'Footer'],
        ['name' => 'Page'],
        ['name' => 'LeftSideBar'],
        ['name' => 'RightSideBar'],
    ];

    // NOTE: The order of the array elements in the LAYOUT_SPACE_MAPPING array isn't critical (it's just pivot data)
    // but unless you have a good reason, just append any new reocrds to the end, to keep in good habits.

    const LAYOUT_SPACE_MAPPING = [
        ['layout_name' => 'FullWidth1',     'space_names' => ['Header', 'Footer', 'Page']],
        ['layout_name' => 'LeftSideBar1',     'space_names' => ['Header', 'Footer', 'Page', 'LeftSideBar']],
        ['layout_name' => 'RightSideBar1',     'space_names' => ['Header', 'Footer', 'Page', 'RightSideBar']],
        ['layout_name' => 'DualSideBar1',     'space_names' => ['Header', 'Footer', 'Page', 'LeftSideBar', 'RightSideBar']],
    ];

    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE COMPONENTS ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const COMPONENTS = [
        ['name' => 'HelloWorld1'],
        ['name' => 'HelloWorld2'],
        ['name' => 'HelloWorld3'],
        ['name' => 'StepIncrementer1'],
        ['name' => 'StepSelector1'],
        ['name' => 'TestEditor1'],
        ['name' => 'PurchaseEditor1'],
        ['name' => 'CreditHistoryEditor1'],
        ['name' => 'Header1'],
        ['name' => 'Footer1'],
        ['name' => 'EmploymentHistoryEditor1'],
        ['name' => 'ResidentialHistoryEditor1'],
        ['name' => 'LoanEditor1'],
        ['name' => 'QuoteResult1'],
        ['name' => 'CallToAction1'],
        ['name' => 'TestEditor2'],
        ['name' => 'TestEditor3'],
        ['name' => 'TestAppable1'],
        ['name' => 'StepIndicator1'],
        ['name' => 'ReferenceEditor1'],
        ['name' => 'DirectDebitEditor1'],
        ['name' => 'ResidentialHistoryEditor2'],
        ['name' => 'RoleEditor1'],
        ['name' => 'FinancialObjectsEditor1'],
        ['name' => 'AssetLoanEditor1'],
        ['name' => 'QuoteTool1'],
        ['name' => 'StepHeader1'],
        ['name' => 'LoanEditor2'],
        ['name' => 'EmploymentHistoryEditor2'],
        ['name' => 'ResidentialHistoryEditor3'],
        ['name' => 'ApplicantEditor1'],
        ['name' => 'CallToAction2'],
        ['name' => 'BidEditor1'],
        ['name' => 'QuoteToolBid1'],
        ['name' => 'LenderOptionsBid1'],
        ['name' => 'AppSubmitter1'],
        ['name' => 'ApplicantEditor2'],
        ['name' => 'StepIndicator2'],
        ['name' => 'StepIncrementer2'],
        ['name' => 'Header2'],
        ['name' => 'StepHeader2'],
        ['name' => 'QuoteResult2'],
        ['name' => 'AppSubmitter2'],
        ['name' => 'AppBadge1'],
        ['name' => 'Button1'],
        ['name' => 'PurchaseEditor4'],
        ['name' => 'ApplicantEditor3'],
        ['name' => 'ApplicantEditor4'],
        ['name' => 'DynamicField1'],
        ['name' => 'NvicInput1'],
        ['name' => 'NvicFinder1'],
        ['name' => 'PurchaseEditor2'],
        ['name' => 'InfoBox1'],
        ['name' => 'ResidentialHistoryEditor4'],
        ['name' => 'EmploymentHistoryEditor3'],
        ['name' => 'QuoteResult3'],
        ['name' => 'PurchaseEditor3'],
        ['name' => 'EmploymentEditor1'],
        ['name' => 'QuoteResult5'],
        ['name' => 'CallToAction3'],
        ['name' => 'PurchaseEditor5'],
        ['name' => 'QuoteTool2'],
        ['name' => 'AppOwnerInfo1'],
        ['name' => 'Image1'],
        ['name' => 'Customisations1'],
        ['name' => 'Button2'],
        ['name' => 'SpouseEditor1'],
        ['name' => 'Disclaimers1'],
        ['name' => 'AppSubmitter3'],
        ['name' => 'Entities1'],
        ['name' => 'Header3'],
        ['name' => 'ApplicantCreator1'],
        ['name' => 'PurchaseEditor6'],
        ['name' => 'ReferenceEditor2'],
        ['name' => 'InviteApplicantButton1'],
        ['name' => 'SaveButton1'],
        ['name' => 'DeletePersonRecordButton1'],
        ['name' => 'EditPersonRecordButton1'],
        ['name' => 'SubNavigation1'],
        ['name' => 'ApplicantEditor5'],
        ['name' => 'IdentificationEditor1'],
        ['name' => 'CreditHistoryEditor2'],
        ['name' => 'ResidentialHistoryEditor5'],
        ['name' => 'EmploymentHistoryEditor4'],
        ['name' => 'AssetEditor1'],
        ['name' => 'LiabilityEditor1'],
        ['name' => 'ExpenseEditor1'],
        ['name' => 'LenderPlentiEntities1'],
        ['name' => 'LenderNowFinanceSpouse1'],
        ['name' => 'LenderSocietyOnePeople1'],
        ['name' => 'LenderPlentiDisclaimers1'],
        ['name' => 'LenderNowFinanceDisclaimers1'],
        ['name' => 'LenderSocietyOneDisclaimers1'],
        ['name' => 'QuoteResult6'],
        ['name' => 'AppSummary1'],
        ['name' => 'StepHeader3'],
        ['name' => 'AppResubmitter1'],
        ['name' => 'LenderPepperEntities1'],
        ['name' => 'LenderPepperDisclaimers1'],
        ['name' => 'LivingExpenseEditor1'],
        ['name' => 'LenderPepperCustomizations1'],
        ['name' => 'LenderPepperExpenses1'],
        ['name' => 'LenderPepperSecurity1'],
        ['name' => 'LenderPepperDirectDebit1'],
        ['name' => 'LenderMorrisApplicant1'],
        ['name' => 'LenderMorrisIncome1'],
        ['name' => 'LenderWisrCustomizations1'],
        ['name' => 'LenderWisrEntities1'],
        ['name' => 'LenderWisrDisclaimers1'],
        ['name' => 'LenderWisrExpenses1'],
        ['name' => 'LenderWisrSecurity1'],
        ['name' => 'MoneyPlaceCustomizations1'],
        ['name' => 'MoneyPlaceEntities1'],
        ['name' => 'MoneyPlaceExpenses1'],
        ['name' => 'MoneyPlaceSecurity1'],
        ['name' => 'MoneyPlaceSubmit1'],
        ['name' => 'AppSubmitter6'],
        ['name' => 'FinanceOneSubmit1'],
        ['name' => 'FinanceOneCustomisations1'],
        ['name' => 'FinanceOneEntities1'],
        ['name' => 'FinanceOneSecurity1'],
        ['name' => 'FinanceOneReference1'],
        ['name' => 'PepperCommercialCustomizations1'],
        ['name' => 'PepperCommercialEntities1'],
        ['name' => 'PepperCommercialDirectDebit1'],
        ['name' => 'PepperCommercialDisclaimer1'],
        ['name' => 'Customizations1'],
        ['name' => 'Money3Customizations1'],
        ['name' => 'Money3Entities1'],
        ['name' => 'AppSubmitter5'],
        ['name' => 'MacquarieCustomisations1'],
        ['name' => 'MacquarieEntities1'],
        ['name' => 'MacquarieSecurity1'],
        ['name' => 'MacquarieFinancialExpense1'],
        ['name' => 'MacquarieApplicant1'],
        ['name' => 'MacquarieSubmit1'],
        ['name' => 'MacquariePurchase1'],
        ['name' => 'MacquarieLivingExpense1'],
        ['name' => 'MacquarieDisclaimer1'],
        ['name' => 'WestpacCustomisations1'],
        ['name' => 'WestpacEntities1'],
        ['name' => 'WestpacSecurity1'],
        ['name' => 'WestpacSubmit1'],
        ['name' => 'NowFinanceDebtConsolidation1'],
        ['name' => 'CPDDEditor1'],
    ];

    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE SUBSCRIPTIONS ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const SUBSCRIPTIONS = [
        ['name' => 'Stepable'],
        ['name' => 'Navable'],
        ['name' => 'Appable'],
    ];

    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE STATE TYPES ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const STATE_TYPES = [
        ['name' => 'enabled'],
        ['name' => 'visible'],
        ['name' => 'included'],
    ];

    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE METHOD TYPES ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const METHOD_TYPES = [
        ['side' => 'client', 'name' => 'allPreviousStepsAreValid'],
        ['side' => 'server', 'name' => 'evaluateConditions'],
        ['side' => 'server', 'name' => 'allPreviousStepsAreValid'],
        ['side' => 'client', 'name' => 'flexRedirect'],
        ['side' => 'client', 'name' => 'flexInviteApplicant'],
        ['side' => 'client', 'name' => 'flexSaveApplication'],
        ['side' => 'client', 'name' => 'editEntity'],
        ['side' => 'client', 'name' => 'flexSave'],
        ['side' => 'client', 'name' => 'flexDelete'],
        ['side' => 'client', 'name' => 'flexSaveAndRedirect'],
        ['side' => 'server', 'name' => 'isApplicationTypeConsumerIndividualNonBorrowingSpouse'],
        ['side' => 'client', 'name' => 'flexSaveAndRedirectAndUpdateParentStepStatus'],
        ['side' => 'server', 'name' => 'b2bEnableSubmit'],
        ['side' => 'client', 'name' => 'flexEditFlow'],
        ['side' => 'server', 'name' => 'applicationTarget'],
        ['side' => 'client', 'name' => 'flexHideIfApplicationIsLocked'],
        ['side' => 'server', 'name' => 'includePreferenceAndPrioritiesForB2BConsumer'],
        ['side' => 'server', 'name' => 'includeIndicativeQuoteForB2BConsumer'],
        ['side' => 'server', 'name' => 'includeIndicativeQuoteForB2BCommercial'],
        ['side' => 'server', 'name' => 'includeReferencesForB2BConsumerBid'],
        ['side' => 'server', 'name' => 'B2bEnableSubmitWithoutQuoteStep'],
        ['side' => 'server', 'name' => 'isApplicationLoanTypeSecured'],
        ['side' => 'server', 'name' => 'doesApplicantHaveAccountantReference'],
        ['side' => 'server', 'name' => 'doesApplicantHaveCreditCardOrPersonalLoanMethod'],
        ['side' => 'server', 'name' => 'IsApplicationTypeCommercial'],
        ['side' => 'server', 'name' => 'IsApplicationTypeConsumer'],
        ['side' => 'server', 'name' => 'isDebtConsolidationMethod'],
    ];

    // !! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE METHOD TYPES ARRAY.
    //
    // Existing ids must not shift (generated via auto increment).
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)

    const TAGS = [
        ['name' => 'b2b'],
        ['name' => 'b2c'],
        ['name' => 'invite'],
        ['name' => 'lender-submission'],
        ['name' => 'assister'],
        ['name' => 'create'],
        ['name' => 'view'],
        ['name' => 'edit'],
    ];

    public static function getConstants()
    {
        return [
            'components' => self::COMPONENTS,
            'layouts' => self::LAYOUTS,
            'spaces' => self::SPACES,
            'subscriptions' => self::SUBSCRIPTIONS,
            'state-types' => self::STATE_TYPES,
            'method-types' => self::METHOD_TYPES,
            'tags' => self::TAGS,
        ];
    }

    public static function setLayoutSpace()
    {
        $mapping = self::LAYOUT_SPACE_MAPPING;

        foreach ($mapping as $map) {
            $layout = Layout::where('name', $map['layout_name'])->first();

            foreach ($map['space_names'] as $spaceName) {
                $space = Space::where('name', $spaceName)->first();

                $layout->spaces()->save($space);
            }
        }
    }
}
