import {
  EquifaxEnumsOrganisationSearchMethod,
  TypeOfEquifaxEnumsCommercialAccountTypeCode,
  TypeOfEquifaxEnumsConsumerAccountTypeCode,
  TypeOfEquifaxEnumsReportType,
  TypeOfNodifiEnumValuesGender,
} from '@nodifi/types';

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

export type EquifaxAccountTypeCodeOptionsType = {
  label: string;
  value: TypeOfEquifaxEnumsCommercialAccountTypeCode | TypeOfEquifaxEnumsConsumerAccountTypeCode;
};

export type EquifaxReportTypeRouteMapType = {
  [key in TypeOfEquifaxEnumsReportType]: string;
};

export type PpsrAttachmentsType = {
  description: string;
  fileName: string;
  fileSize: string;
  link: string;
  registrationNumber: string;
  restrictionDetail: string;
};

export type EquifaxApplyPersonData = {
  id?: string;
  firstName: string;
  middleName: string;
  lastName: string;
  fullName: string;
  dateOfBirth: Date | null;
  gender: TypeOfNodifiEnumValuesGender | null;
  driversLicenceNumber?: string;
  currentAddress: {
    streetName: string;
    streetType: string;
    state: string;
    fullAddress: string;
  };
  previousAddress?: {
    streetName: string;
    streetType: string;
    state: string;
    fullAddress: string;
  };
};

export type EquifaxApplyBusinessData = {
  id?: string;
  legalEntityName?: string;
  businessName: string;
  abn?: string;
  acn?: string;
};

export interface BaseEquifaxReportDrawer {
  application?: string;
  availableProducts: App.Equifax.Data.ProductData[];
}

export const EquifaxSearchTypeOptions = [
  {
    value: EquifaxEnumsOrganisationSearchMethod.EntityName,
    label: 'Name',
  },
  {
    value: EquifaxEnumsOrganisationSearchMethod.Abn,
    label: 'ABN',
  },
  {
    value: EquifaxEnumsOrganisationSearchMethod.Acn,
    label: 'ACN',
  },
];
export type KeyOfEquifaxSearchTypeOptions = keyof typeof EquifaxSearchTypeOptions;
export type TypeOfEquifaxSearchTypeOptions = (typeof EquifaxSearchTypeOptions)[KeyOfEquifaxSearchTypeOptions];
