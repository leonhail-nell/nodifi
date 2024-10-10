import { QuoteResultsTableData } from '@/components';
import { QuoteFormSchemaType } from '@/schemas';

export interface BasicTermsAndFeesDrawerProps {
  lender?: QuoteResultsTableData & { paymentTerms?: string };
}

export interface AssetDetailsCardProps {
  assetType?: string;
  assetSubType?: string;
  electricVehicle?: string;
  vendorType?: string;
  assetCondition?: string;
  assetYear?: string;
  nvic?: string;
}

export interface LoanRequirementsCardProps {
  purchasePrice?: string;
  requiredLoanAmount?: string;
  preferredLoanTerm?: string;
}

export interface ApplicantSituationCommercialCardProps {
  verificationMethod?: string;
  gstRegistration?: Date;
  businessType?: string;
  assetBacked?: string;
  creditDefaults?: string;
  previouslyBankrupt?: boolean;
  creditScore?: string;
}

export interface ApplicantSituationCardProps {
  dateOfBirth?: Date;
  residentialStatus?: string;
  creditHistory?: string;
  previouslyBankrupt?: boolean;
  creditScore?: string;
}

export interface EditLoanRequirementsDrawerProps {
  onSave: (quote: QuoteFormSchemaType) => void;
}

export interface EditAssetDetailsDrawerProps {
  onSave: (quote: QuoteFormSchemaType) => void;
}

export interface EditApplicantSituationDrawerProps {
  isForBusiness?: boolean;
  onSave: (quote: QuoteFormSchemaType) => void;
}

export interface SaveQuoteDrawerProps {
  name?: string;
  onSave: (quote: QuoteFormSchemaType) => void;
}

export interface SaveAsQuoteDrawerProps {
  onSave: (quote: QuoteFormSchemaType) => Promise<void> | void;
}

export interface QuoteResultsProps {
  saveQuoteDrawerProps: Pick<SaveQuoteDrawerProps, 'onSave'>;
  saveAsQuoteDrawerProps: Pick<SaveAsQuoteDrawerProps, 'onSave'>;
  generateQuotePdfDrawerProps: Pick<GenerateQuotePdfDrawerProps, 'onSave'>;
  onProceedToApplication?: (quote: QuoteFormSchemaType) => void;
  quote?: QuoteFormSchemaType;
  results?: App.Data.Quotes.ResultData[];
  isLoading?: boolean;
  isForBusiness?: boolean;
  isSaved?: boolean;
  isWizard?: boolean;
  isApplicationQuote?: boolean;
  onChange: (quote: QuoteFormSchemaType) => void;
  onClickResult?: (row: QuoteResultsTableData) => void;
}

export interface GenerateQuotePdfDrawerProps {
  id?: string;
  name?: string;
  isSaved: boolean;
  results?: App.Data.Quotes.ResultData[];
  onSave: (lenders: string[], name?: string, id?: string, data?: QuoteFormSchemaType) => Promise<void> | void;
}
