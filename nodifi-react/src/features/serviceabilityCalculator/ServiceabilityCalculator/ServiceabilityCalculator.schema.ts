import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
} from '@/types/enums';
import { z } from 'zod';

export const serviceabilityCalculatorFormWrapperSchema = z.object({
  applicants: z.string({
    required_error: 'Number of applicants is required.',
  }),
  relationshipStatus: z.nativeEnum(NodifiServiceabilityEnumRelationshipStatus, {
    required_error: 'Relationship Status is required.',
  }),
  dependantCount: z.string(),
  residentialStatus: z.nativeEnum(NodifiServiceabilityEnumResidentialStatus, {
    required_error: 'Residential Status is required.',
  }),
  state: z.nativeEnum(EnumsAuState, {
    required_error: 'State is required.',
  }),
  accommodationExpense: z.string().optional(),
  creditCardLimit: z.string().optional(),
  otherLiabilityExpenses: z.string().optional(),
  generalLivingDeclared: z.string().optional(),
  ownerOccupiedMortgageBalance: z.string().optional(),
  netMonthlyTotalIncomePrimaryApplicant: z.string({
    required_error: 'Net Monthly (primary applicant) is required',
  }),
  netMonthlyTotalIncomeSecondaryApplicant: z.string({
    required_error: 'Net Monthly (secondary applicant) is required',
  }),
  netMonthlyTotalIncomeNonBorrowingSpouse: z.string({
    required_error: 'Net Monthly (non-borrowing spouse) is required',
  }),
  newCommitmentMonthlyPayment: z.string({ required_error: 'New Payment Estimate is required' }),
});

export type ServiceabilityCalculatorFormWrapperSchemaType = z.infer<typeof serviceabilityCalculatorFormWrapperSchema>;
