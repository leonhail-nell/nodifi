import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';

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
