import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
} from '@nodifi/types';
import { z } from 'zod';

export const serviceabilityCalculatorSchema = z.object({
  applicants: z.string({
    error: 'Number of applicants is required.',
  }),
  relationshipStatus: z.nativeEnum(NodifiServiceabilityEnumRelationshipStatus, {
    error: 'Relationship Status is required.',
  }),
  dependantCount: z.string(),
  residentialStatus: z.nativeEnum(NodifiServiceabilityEnumResidentialStatus, {
    error: 'Residential Status is required.',
  }),
  state: z.nativeEnum(EnumsAuState, {
    error: 'State is required.',
  }),
  accommodationExpense: z.string().optional(),
  creditCardLimit: z.string().optional(),
  otherLiabilityExpenses: z.string().optional(),
  generalLivingDeclared: z.string().optional(),
  ownerOccupiedMortgageBalance: z.string().optional(),
  netMonthlyTotalIncomePrimaryApplicant: z.string({
    error: 'Net Monthly (primary applicant) is required',
  }),
  netMonthlyTotalIncomeSecondaryApplicant: z.string({
    error: 'Net Monthly (secondary applicant) is required',
  }),
  netMonthlyTotalIncomeNonBorrowingSpouse: z.string({
    error: 'Net Monthly (non-borrowing spouse) is required',
  }),
  newCommitmentMonthlyPayment: z.string({ error: 'New Payment Estimate is required' }),
});

export type ServiceabilityCalculatorSchemaType = z.infer<typeof serviceabilityCalculatorSchema>;
