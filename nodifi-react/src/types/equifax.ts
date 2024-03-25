// TODO: Swap these enums and move the constant to its folder once the BE part is ready.

export interface EquifaxBaseProps {
  canUseEquifax?: boolean;
}

export type EquifaxFilters = {
  reportType?: string;
  user?: string;
  dateFrom?: string;
  dateTo?: string;
};

export const EquifaxReportMethodEnum = {
  PersonalDetails: 'Personal Details',
  FileNumber: 'File Number',
} as const;
export type KeyOfEquifaxReportMethodEnum = keyof typeof EquifaxReportMethodEnum;
export type TypeOfEquifaxReportMethodEnum = (typeof EquifaxReportMethodEnum)[KeyOfEquifaxReportMethodEnum];

export const consentAndReportOptionsOptions = [
  'I have obtained written consent to access this individuals credit file on their behalf.',
  'Consent obtained to include consumer and Commercial data',
  'Include trading history (+$10)',
];
