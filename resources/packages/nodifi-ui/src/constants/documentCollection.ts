import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';

export const DOCUMENT_UPLOAD_MAX_FILE_SIZE = 20 * 1024 * 1024; // 20MB
export const DOCUMENT_UPLOAD_ACCEPTED_EXTENSIONS = ['.png', '.jpeg', '.jpg', '.pdf', '.doc', '.docx'] as const;

export const DocumentCollectionType = {
  identification: 'identification',
  income: 'income',
  bankStatements: 'bank-statements',
  custom: 'custom',
} as const;
export type KeyOfDocumentCollectionType = keyof typeof DocumentCollectionType;
export type TypeOfDocumentCollectionType = (typeof DocumentCollectionType)[KeyOfDocumentCollectionType];

export const DocumentCollectionTypeOptions = [
  {
    value: DocumentCollectionType.identification,
    label: 'Identification',
  },
  {
    value: DocumentCollectionType.income,
    label: 'Income',
  },
  {
    value: DocumentCollectionType.bankStatements,
    label: 'Statements',
  },
  {
    value: DocumentCollectionType.custom,
    label: 'Other Documents',
  },
] as const;

export const DocumentCollectionIndividualIdentificationOptions = [
  DocumentCollectionEnumsDocumentType.DriversLicence,
  DocumentCollectionEnumsDocumentType.Passport,
  DocumentCollectionEnumsDocumentType.Medicare,
  DocumentCollectionEnumsDocumentType.ProofOfAgeCard,
  DocumentCollectionEnumsDocumentType.SelfieID,
  DocumentCollectionEnumsDocumentType.VisaDocumentation,
  DocumentCollectionEnumsDocumentType.CouncilRatesNotice,
] as const;

export const DocumentCollectionIndividualIncomeOptions = [
  DocumentCollectionEnumsDocumentType.TaxReturn,
  DocumentCollectionEnumsDocumentType.Payslips,
  DocumentCollectionEnumsDocumentType.RentalIncome,
  DocumentCollectionEnumsDocumentType.NoticeOfAssessment,
] as const;

export const DocumentCollectionIndividualBankStatementsOptions = [
  DocumentCollectionEnumsDocumentType.BankStatements3Months,
  DocumentCollectionEnumsDocumentType.BankStatements6Months,
  DocumentCollectionEnumsDocumentType.BankStatements12Months,
  DocumentCollectionEnumsDocumentType.Centrelink,
] as const;

export const DocumentCollectionEntityIdentificationOptions = [
  DocumentCollectionEnumsDocumentType.TrustDeed,
  DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
] as const;

export const DocumentCollectionEntityBankStatementsOptions = [
  DocumentCollectionEnumsDocumentType.BankStatements3Months,
  DocumentCollectionEnumsDocumentType.BankStatements6Months,
  DocumentCollectionEnumsDocumentType.BankStatements12Months,
  DocumentCollectionEnumsDocumentType.AtoIntegratedClientAccount,
  DocumentCollectionEnumsDocumentType.AtoIncomeTaxAccount,
] as const;

export const DocumentCollectionEntityIncomeOptions = [
  DocumentCollectionEnumsDocumentType.TaxReturn,
  DocumentCollectionEnumsDocumentType.ProfitAndLossStatement,
  DocumentCollectionEnumsDocumentType.BalanceSheet,
  DocumentCollectionEnumsDocumentType.BasStatements,
] as const;

export const DocumentCollectionFinishStates = {
  pending: 'pending',
  uploading: 'uploading',
  finishing: 'finishing',
  finishedWithFailures: 'finishedWithFailures',
  finished: 'finished',
} as const;
export type KeyOfDocumentCollectionFinishStates = keyof typeof DocumentCollectionFinishStates;
export type TypeOfDocumentCollectionFinishStates =
  (typeof DocumentCollectionFinishStates)[KeyOfDocumentCollectionFinishStates];
