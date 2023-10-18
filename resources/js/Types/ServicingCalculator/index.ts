import type {
  TypeOfEnumsAuState,
  TypeOfNodifiServiceabilityEnumRelationshipStatus,
  TypeOfNodifiServiceabilityEnumResidentialStatus,
} from '../enums';

export type ServicingCalculatorForm = {
  newCommitmentMonthlyPayment: number | null;
  accommodationExpense: number | null;
  creditCardLimit: number | null;
  ownerOccupiedMortgageBalance: number | null;
  otherLiabilityExpenses: number | null;
  generalLivingDeclared: number | null;
  applicants: number | null;
  relationshipStatus: TypeOfNodifiServiceabilityEnumRelationshipStatus;
  dependantCount: number | null;
  residentialStatus: TypeOfNodifiServiceabilityEnumResidentialStatus;
  netMonthlyTotalIncomePrimaryApplicant: number | null;
  netMonthlyTotalIncomeSecondaryApplicant: number | null;
  netMonthlyTotalIncomeNonBorrowingSpouse: number | null;
  state: TypeOfEnumsAuState;
};
