import { TypeOfEnumsApplicationsProductType, TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
import { QuoteResultsTableData } from '../components';
import {
  ApplicantSituationFormCommercialSchemaType,
  ApplicantSituationFormSchemaType,
  AssetInformationFormSchemaType,
  LoanRequirementsFormSchemaType,
  QuoteCustomisationFormSchemaType,
} from '../schemas';

export type QuoteForm = QuoteFormBase & (ApplicantSituationConsumer | ApplicantSituationCommercial);

export type QuoteFormBase = {
  id: number;
  results: App.Data.Quotes.ResultData[];
  assetInformation: AssetInformationFormSchemaType;
  loanRequirements: LoanRequirementsFormSchemaType;
  quoteCustomisation: QuoteCustomisationFormSchemaType;
};

export type ApplicantSituationConsumer = {
  type: Extract<TypeOfNodifiEnumValuesAppLoanType, 'Consumer Asset'>;
  templateDetails: {
    name: string;
    description: string;
  };
  applicantSituation: ApplicantSituationFormSchemaType;
};

export type ApplicantSituationCommercial = {
  type: Extract<TypeOfNodifiEnumValuesAppLoanType, 'Commercial Asset'>;
  templateDetails: {
    name: string;
    description: string;
  };
  applicantSituationCommercial: ApplicantSituationFormCommercialSchemaType;
};

export type SelectedApplicationQuote = QuoteResultsTableData & {
  paymentTerms?: string;
  type?: TypeOfEnumsApplicationsProductType;
};

export interface QuotePurchaseTotals {
  gstFreeAmount?: string;
  purchaseAmount: string;
  purchaseAmountExGst?: string;
  cashDeposit: string;
  tradeInAmount: string;
  payoutAmount: string;
  amountRequired: string;
  type: TypeOfEnumsApplicationsProductType;
}
