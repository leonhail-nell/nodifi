import { LendersIntegrationsPepperEnumRiskTier, LendersIntegrationsPepperEnumSubmissionTarget } from '@nodifi/types';
import z from 'zod';
import { pepperConsumerPersonSchema } from './PepperConsumerPerson.schema';

export const pepperConsumerSchema = z.object({
  form: z.string(),
  lenderNotes: z.string(),
  accountName: z.string(),
  accountBsb: z.string(),
  accountNumber: z.string(),
  people: z.array(pepperConsumerPersonSchema),
  submissionTarget: z.nativeEnum(LendersIntegrationsPepperEnumSubmissionTarget).nullable(),
  riskTier: z.nativeEnum(LendersIntegrationsPepperEnumRiskTier).nullable(),
  hasAcceptedTerms: z.boolean(),
  whatIsThePurposeOfThisApplication: z.string(),
  whyDoesThisLoanTermSuitYourRequirements: z.string().nullable(),
  whyDoesThisLoanTermSuitYourRequirementsOther: z.string(),
  whatAreYouLookingForInYourLoan: z.array(z.string()),
  whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan: z.string().nullable(),
  anyForeseeableChangesImpactingLoanRepayment: z.boolean().nullable(),
  howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange: z.string(),
  areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm: z
    .boolean()
    .nullable(),
  doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan:
    z.boolean().nullable(),
  whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment: z.string().nullable(),
  whyAreYouLookingAtRefinancing: z.string().nullable(),
  whyAreYouLookingAtRefinancingOther: z.string(),
  isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan: z.boolean().nullable(),
  howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore: z.string().nullable(),
  howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther: z.string(),
  displayRefinancingQuestions: z.boolean().nullable(),
  displayIncreaseInLoanAmountForFinancingCostOfInsurance: z.boolean().nullable(),
  displayBalloonPaymentQuestions: z.boolean().nullable(),
  displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan: z.boolean().nullable(),
  terms: z.string(),
});

const pepperCommercialSchema = z.object({});

export const lenderSpecificDataSchema = z.union([
  // All schemas that can be submitted as lender-specific data.
  pepperConsumerSchema,
  pepperCommercialSchema,
]);

export type LenderSpecificDataSchemaType = z.infer<typeof lenderSpecificDataSchema>;
export type PepperConsumerSchemaType = z.infer<typeof pepperConsumerSchema>;
