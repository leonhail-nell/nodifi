import { type Option } from '@/Types';
import { type TypeOfNodifiEnumValuesApplicationType, type TypeOfNodifiEnumValuesLoanType } from '@nodifi/types';

export type TickFlickLoanTypeOption = Option & {
  loanType: TypeOfNodifiEnumValuesLoanType;
  applicationType: TypeOfNodifiEnumValuesApplicationType;
};
