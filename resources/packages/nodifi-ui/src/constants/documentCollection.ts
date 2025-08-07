import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';

export const DocumentCollectionType = {
  identification: 'identification',
  income: 'income',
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
    value: DocumentCollectionType.custom,
    label: 'Other Documents',
  },
] as const;

export const DocumentCollectionIndividualIdentificationOptions = [
  DocumentCollectionEnumsDocumentType.DriversLicense,
  DocumentCollectionEnumsDocumentType.Passport,
  DocumentCollectionEnumsDocumentType.Medicare,
  DocumentCollectionEnumsDocumentType.ProofOfAgeCard,
  DocumentCollectionEnumsDocumentType.SelfieID,
  DocumentCollectionEnumsDocumentType.VisaDocumentation,
  DocumentCollectionEnumsDocumentType.CouncilRatesNotice,
] as const;

export const DocumentCollectionIndividualBankStatementsOptions = [
  DocumentCollectionEnumsDocumentType.BankStatements3Months,
  DocumentCollectionEnumsDocumentType.BankStatements6Months,
  DocumentCollectionEnumsDocumentType.BankStatements12Months,
  DocumentCollectionEnumsDocumentType.Centrelink,
] as const;

export const DocumentCollectionEntityIdentificationOptions = [
  DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
] as const;

export const DocumentCollectionIndividualIncomeOptions = [
  DocumentCollectionEnumsDocumentType.TaxReturn,
  DocumentCollectionEnumsDocumentType.Payslip,
  DocumentCollectionEnumsDocumentType.RentalIncome,
  DocumentCollectionEnumsDocumentType.NoticeOfAssessment,
] as const;

export const DocumentCollectionEntityIncomeOptions = [DocumentCollectionEnumsDocumentType.TaxReturn] as const;
