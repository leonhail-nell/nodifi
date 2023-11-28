import { FormHandle } from '@/types';
import {
  EnumsAuState,
  KeyOfEnumsAuState,
  KeyOfNodifiServiceabilityEnumRelationshipStatus,
  KeyOfNodifiServiceabilityEnumResidentialStatus,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
  TypeOfEnumsAuState,
  TypeOfNodifiServiceabilityEnumRelationshipStatus,
  TypeOfNodifiServiceabilityEnumResidentialStatus,
} from '@/types/enums';
import { ServiceabilityCalculatorFormWrapperSchemaType } from './ServiceabilityCalculator.schema';

export interface ServiceabilityCalculatorFormWrapperProps {}

export interface ServiceabilityCalculatorFormWrapperHandle
  extends FormHandle<ServiceabilityCalculatorFormWrapperSchemaType> {}

export type SerivicingCalculatorFormType = {
  applicants: string;
  relationshipStatus: (typeof NodifiServiceabilityEnumRelationshipStatus)[KeyOfNodifiServiceabilityEnumRelationshipStatus];
  dependantCount: string;
  residentialStatus: (typeof NodifiServiceabilityEnumResidentialStatus)[KeyOfNodifiServiceabilityEnumResidentialStatus];
  state: (typeof EnumsAuState)[KeyOfEnumsAuState];
  accommodationExpense?: string;
  creditCardLimit?: string;
  otherLiabilityExpenses?: string;
  generalLivingDeclared?: string;
  ownerOccupiedMortgageBalance?: string;
  netMonthlyTotalIncomePrimaryApplicant: string | null;
  netMonthlyTotalIncomeSecondaryApplicant: string | null;
  netMonthlyTotalIncomeNonBorrowingSpouse: string | null;
  newCommitmentMonthlyPayment: string | null;
};

export type ApplicationInformationFormType = {
  applicants: number;
  relationshipStatus: (typeof NodifiServiceabilityEnumRelationshipStatus)[KeyOfNodifiServiceabilityEnumRelationshipStatus];
  dependantCount: number;
  residentialStatus: (typeof NodifiServiceabilityEnumResidentialStatus)[KeyOfNodifiServiceabilityEnumResidentialStatus];
  state: (typeof EnumsAuState)[KeyOfEnumsAuState];
};

export type ExpensesFormType = {
  accommodationExpense: number | null;
  creditCardLimit: number | null;
  otherLiabilityExpenses: number | null;
  generalLivingDeclared: number | null;
  ownerOccupiedMortgageBalance: number | null;
};

export type IncomeFormType = {
  netMonthlyTotalIncomePrimaryApplicant: number | null;
  netMonthlyTotalIncomeSecondaryApplicant: number | null;
  netMonthlyTotalIncomeNonBorrowingSpouse: number | null;
};

export type MonthlyCommitmentFormType = {
  newCommitmentMonthlyPayment: number | null;
};

export type ServiceabilityCalculatorRequest = {
  applicants?: string;
  relationship_status: TypeOfNodifiServiceabilityEnumRelationshipStatus;
  dependant_count?: string;
  residential_status: TypeOfNodifiServiceabilityEnumResidentialStatus;
  state: TypeOfEnumsAuState;
  accommodation_expense?: string;
  credit_card_limit?: string;
  other_liability_expenses?: string;
  general_living_declared?: string;
  owner_occupied_mortgage_balance?: string;
  net_monthly_total_income_primary_applicant?: string;
  net_monthly_total_income_secondary_applicant?: string;
  net_monthly_total_income_non_borrowing_spouse?: string;
  new_commitment_monthly_payment?: string;
};
