import { ReferenceBaseTypes } from '../constants';
import {
  ApplicantSituationFormCommercialSchemaType,
  ApplicantSituationFormSchemaType,
  AssetInformationFormSchemaType,
  LoanRequirementsFormSchemaType,
  QuoteCustomisationFormSchemaType,
  TemplateDetailsFormSchemaType,
} from '../schemas';

export type KeyOfReferenceBaseTypes = keyof typeof ReferenceBaseTypes;
export type TypeOfReferenceBaseTypes = (typeof ReferenceBaseTypes)[KeyOfReferenceBaseTypes];

export interface LoanPurposeStepProps {
  onClickPersonal: () => void;
  onClickBusiness: () => void;
}

export interface FormState {
  templateDetails?: TemplateDetailsFormSchemaType;
  assetInformation?: AssetInformationFormSchemaType;
  loanRequirements?: LoanRequirementsFormSchemaType;
  applicantSituation?: ApplicantSituationFormSchemaType;
  applicantSituationCommercial?: ApplicantSituationFormCommercialSchemaType;
  quoteCustomisation?: QuoteCustomisationFormSchemaType;
}

export const QuoteWizardSteps = {
  loanPurpose: 'loanPurpose',
  assetInformation: 'assetInformation',
  loanRequirements: 'loanRequirements',
  applicantSituation: 'applicantSituation',
  quoteCustomisation: 'quoteCustomisation',
  quoteResults: 'quoteResults',
} as const;

export type QuoteWizardStepsType = keyof typeof QuoteWizardSteps;

export type QuoteWizardStepper = {
  [Key in QuoteWizardStepsType]: Step;
};

export type Step = {
  isValid: (isForBusiness?: boolean) => boolean | Promise<boolean | undefined> | void;
  name?: string;
  description?: string;
  back?: () => void;
  storeStepState?: () => void;
  onNext?: () => void;
};
