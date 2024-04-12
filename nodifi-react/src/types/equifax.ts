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

type EquifaxRequestErrorMessageType = {
  message: string[];
};

export interface EquifaxRequestErrorType {
  data?: EquifaxRequestErrorMessageType;
  status: number;
  statusText: string;
}

export interface EquifaxEnableIntegrationErrorType {
  response: EquifaxRequestErrorType;
}

export interface EquifaxReportHistoryQuery {
  page?: string | number;
  per_page?: string | number;
  reportType?: string;
  user?: string;
  dateFrom?: string;
  dateTo?: string;
}

export interface EquifaxReportHistoryResponseMeta {
  next_page_url: string | null;
  prev_page_url: string | null;
  total: number;
  last_page: number;
}
