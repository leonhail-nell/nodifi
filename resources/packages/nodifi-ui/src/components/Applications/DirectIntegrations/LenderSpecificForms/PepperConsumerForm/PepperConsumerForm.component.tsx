import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { EnablementDirectIntegrationsEnumsLenderSpecificForm } from '@nodifi/types';
import { useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLenderSpecificForm } from '../../../../../hooks';
import { pepperConsumerSchema, PepperConsumerSchemaType } from '../../../../../schemas/LenderSpecificData.schema';
import { LenderSpecificFormProps } from '../../../../../types';
import { DirectDebitSection } from './DirectDebitSection.component';
import { DisclaimersSection } from './DisclaimersSection.component';
import { LenderNotesSection } from './LenderNotesSection.component';
import { LenderSpecificSection } from './LenderSpecificSection.component';
import { PeopleSection } from './PeopleSection.component';

export const PepperConsumerForm = ({ setHandleSubmit }: LenderSpecificFormProps) => {
  const { data } = useLenderSpecificForm(EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer);

  const methods = useForm<PepperConsumerSchemaType>({
    resolver: zodResolver(pepperConsumerSchema),
    mode: 'onBlur',
    defaultValues: {
      terms: '',
      hasAcceptedTerms: false,
      lenderNotes: '',
      accountName: '',
      accountBsb: '',
      accountNumber: '',
      people: [],
      submissionTarget: null,
      riskTier: null,
      whyDoesThisLoanTermSuitYourRequirements: null,
      whyDoesThisLoanTermSuitYourRequirementsOther: '',
      whatAreYouLookingForInYourLoan: [],
      whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan: null,
      anyForeseeableChangesImpactingLoanRepayment: null,
      howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange: '',
      areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm: null,
      doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan:
        null,
      whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment: null,
      whyAreYouLookingAtRefinancing: '',
      whyAreYouLookingAtRefinancingOther: '',
      isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan: null,
      howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore: '',
      howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther: '',
    },
    ...(data && {
      values: {
        ...data,
      },
    }),
  });

  const { handleSubmit } = methods;

  useEffect(() => setHandleSubmit(handleSubmit), [setHandleSubmit, handleSubmit]);

  return (
    <FormProvider {...methods}>
      <Stack spacing={3}>
        <LenderNotesSection />
        <Divider />
        <DirectDebitSection />
        <Divider />
        <PeopleSection />
        <Divider />
        <LenderSpecificSection />
        <Divider />
        <DisclaimersSection />
      </Stack>
    </FormProvider>
  );
};
