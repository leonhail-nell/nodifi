import { type Option, type TypeOfNodifiEnumValuesApplicationType, type TypeOfNodifiEnumValuesLoanType } from '@/Types';

export type TickFlickLoanTypeOption = Option & {
  loanType: TypeOfNodifiEnumValuesLoanType;
  applicationType: TypeOfNodifiEnumValuesApplicationType;
};
