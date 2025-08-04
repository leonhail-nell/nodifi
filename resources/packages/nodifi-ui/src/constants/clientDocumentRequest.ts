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
  {
    label: DocumentCollectionEnumsDocumentType.DriversLicense,
    value: DocumentCollectionEnumsDocumentType.DriversLicense,
  },
  {
    label: DocumentCollectionEnumsDocumentType.Passport,
    value: DocumentCollectionEnumsDocumentType.Passport,
  },
  {
    label: DocumentCollectionEnumsDocumentType.Medicare,
    value: DocumentCollectionEnumsDocumentType.Medicare,
  },
  {
    label: DocumentCollectionEnumsDocumentType.ProofOfAgeCard,
    value: DocumentCollectionEnumsDocumentType.ProofOfAgeCard,
  },
  {
    label: DocumentCollectionEnumsDocumentType.SelfieID,
    value: DocumentCollectionEnumsDocumentType.SelfieID,
  },
  {
    label: DocumentCollectionEnumsDocumentType.VisaDocumentation,
    value: DocumentCollectionEnumsDocumentType.VisaDocumentation,
  },
] as const;

export const DocumentCollectionIndividualIncomeOptions = [
  {
    label: DocumentCollectionEnumsDocumentType.Payslip,
    value: DocumentCollectionEnumsDocumentType.Payslip,
  },
  {
    label: DocumentCollectionEnumsDocumentType.RentalIncome,
    value: DocumentCollectionEnumsDocumentType.RentalIncome,
  },
  {
    label: DocumentCollectionEnumsDocumentType.TaxReturn,
    value: DocumentCollectionEnumsDocumentType.TaxReturn,
  },
  {
    label: DocumentCollectionEnumsDocumentType.NoticeOfAssessment,
    value: DocumentCollectionEnumsDocumentType.NoticeOfAssessment,
  },
  {
    label: DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
    value: DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
  },
] as const;

export const DocumentCollectionEntityIdentificationOptions = [
  {
    label: DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
    value: DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
  },
] as const;

export const DocumentCollectionEntityIncomeOptions = [
  {
    label: DocumentCollectionEnumsDocumentType.TaxReturn,
    value: DocumentCollectionEnumsDocumentType.TaxReturn,
  },
] as const;

export const DocumentCollectionIndividualIdentificationItems = [
  DocumentCollectionEnumsDocumentType.DriversLicense,
  DocumentCollectionEnumsDocumentType.Passport,
  DocumentCollectionEnumsDocumentType.Medicare,
  DocumentCollectionEnumsDocumentType.ProofOfAgeCard,
  DocumentCollectionEnumsDocumentType.SelfieID,
  DocumentCollectionEnumsDocumentType.VisaDocumentation,
] as const;

export const DocumentCollectionEntityIdentificationItems = [
  DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
] as const;

export const DocumentCollectionIndividualIncomeItems = [
  DocumentCollectionEnumsDocumentType.TaxReturn,
  DocumentCollectionEnumsDocumentType.Payslip,
  DocumentCollectionEnumsDocumentType.RentalIncome,
  DocumentCollectionEnumsDocumentType.NoticeOfAssessment,
  DocumentCollectionEnumsDocumentType.CertifiedTrustDeed,
] as const;

export const DocumentCollectionEntityIncomeItems = [DocumentCollectionEnumsDocumentType.TaxReturn] as const;
