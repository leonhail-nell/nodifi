export interface EquifaxReportStatusData {
  id: string;
  reportType: string;
  description: string;
  status: TypeOfEquifaxReportStatus;
  date: string;
  file: string;
}

export const EquifaxReportStatus = {
  Running: 'Running',
  Complete: 'Complete',
  Failed: 'Failed',
} as const;
export type KeyOfEquifaxReportStatus = keyof typeof EquifaxReportStatus;
export type TypeOfEquifaxReportStatus = (typeof EquifaxReportStatus)[KeyOfEquifaxReportStatus];

export const EquifaxReportTypes = {
  AllReports: 'All Reports',
  ScoreSeeker: 'Score Seeker',
  CommercialApply: 'Commercial Apply',
  Apply: 'Apply',
  PPSRSearch: 'PPSR Search',
  CompanyExtract: 'Company Extract',
} as const;
export type KeyOfEquifaxReportTypes = keyof typeof EquifaxReportTypes;
export type TypeOfEquifaxReportTypes = (typeof EquifaxReportTypes)[KeyOfEquifaxReportTypes];

export const EquifaxUsers = {
  AllUsers: 'All Users',
} as const;
export type KeyOfEquifaxUsers = keyof typeof EquifaxUsers;
export type TypeOfEquifaxUsers = (typeof EquifaxUsers)[KeyOfEquifaxUsers];

export type EquifaxFilters = {
  reportType?: TypeOfEquifaxReportTypes;
  user?: TypeOfEquifaxUsers;
  dateFrom?: string;
  dateTo?: string;
};
