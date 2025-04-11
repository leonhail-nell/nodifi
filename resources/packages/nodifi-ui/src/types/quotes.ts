import {
  ApplicantSituationFormCommercialSchemaType,
  ApplicantSituationFormSchemaType,
  AssetInformationFormSchemaType,
  LoanRequirementsFormSchemaType,
  QuoteCustomisationFormSchemaType,
} from '@/schemas';
import { TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';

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
