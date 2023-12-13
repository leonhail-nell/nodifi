import { QuoteResultsTableData } from '@/components';
import { QuoteFormSchemaType } from '@/pages';
import { Dispatch, SetStateAction } from 'react';

export interface BasicTermsAndFeesDrawerProps {
  open: boolean;
  lender?: QuoteResultsTableData & { paymentTerms?: string };
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onCancel?: () => void;
}

export interface AssetDetailsCardProps {
  assetType?: string;
  assetSubType?: string;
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

export interface EditLoanRequirementsProps {
  open: boolean;
  isForBusiness?: boolean;
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onSave: (quote: QuoteFormSchemaType) => void;
  onCancel?: () => void;
}

export interface EditAssetDetailsDrawerProps {
  open: boolean;
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onSave: (quote: QuoteFormSchemaType) => void;
  onCancel?: () => void;
}

export interface EditApplicantSituationDrawerProps {
  isForBusiness?: boolean;
  open: boolean;
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onSave: (quote: QuoteFormSchemaType) => void;
  onCancel?: () => void;
}

export interface SaveQuoteDrawerProps {
  name?: string;
  open: boolean;
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onSave: (quote: QuoteFormSchemaType) => void;
  onCancel?: () => void;
}

export interface SaveAsQuoteDrawerProps {
  open: boolean;
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onSaveAs: (quote: QuoteFormSchemaType) => Promise<void> | void;
  onCancel?: () => void;
}

export interface QuoteResultsProps {
  saveQuoteDrawerProps: Pick<SaveQuoteDrawerProps, 'onSave' | 'onCancel'>;
  saveAsQuoteDrawerProps: Pick<SaveAsQuoteDrawerProps, 'onSaveAs' | 'onCancel'>;
  generateQuotePdfDrawerProps: Pick<GenerateQuotePdfDrawerProps, 'onSave' | 'onCancel'>;
  onProceedToApplication?: (quote: QuoteFormSchemaType) => void;
  quote?: QuoteFormSchemaType;
  results?: App.Data.Quotes.ResultData[];
  isLoading?: boolean;
  isForBusiness?: boolean;
  isSaved?: boolean;
  onChange: (quote: QuoteFormSchemaType) => void;
}

export interface GenerateQuotePdfDrawerProps {
  id?: number;
  name?: string;
  isSaved: boolean;
  results?: App.Data.Quotes.ResultData[];
  open: boolean;
  setOpenState: Dispatch<SetStateAction<boolean>>;
  onSave: (lenders: string[], name?: string, id?: number) => Promise<void> | void;
  onCancel?: () => void;
}
