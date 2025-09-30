import SvgIcon from '@mui/material/SvgIcon';
import { SimpleKYCNewReportSteps } from '../constants';

export interface SimpleKYCStatus {
  name: string;
  final: boolean;
}

interface getSimpleKYCLinks {
  pdf: string;
  self: string;
  tree: string;
}

export interface SimpleKYCData {
  id: string;
  entity: string;
  abn: string;
  acn: string;
  external_reference: string | null;
  source: string;
  status: SimpleKYCStatus;
  created_at: string;
  updated_at: string;
  owner: unknown;
  links: getSimpleKYCLinks;
}

export interface SimpleKYCMenuProps {
  menuItems?: SimpleKYCMenuItem[];
}

export interface SimpleKYCMenuItem {
  icon: typeof SvgIcon | null;
  text: string;
  onClick: () => void;
}

//  New SKYC Report Types
export interface SimpleKYSearchStatus {
  source: string;
  value: string;
}

export interface SimpleKYSearchEntity {
  name: string;
  type: string;
}
export interface SimpleKYSearchCData {
  id: string;
  entity: SimpleKYSearchEntity;
  abn: string;
  acn: string;
  source: string;
  status: SimpleKYSearchStatus;
}

export interface SimpleKYCResponseMeta {
  path: string;
  per_page: number;
  next_cursor: string | null;
  prev_cursor: string | null;
}

export type SimpleKycStep = {
  stepName: SimpleKYCNewReportStepsType;
  subtitle: string;
};

export type SimpleKYCNewReportStepsType = keyof typeof SimpleKYCNewReportSteps;

export type SimpleKYCNewReportStepper = {
  [Key in SimpleKYCNewReportStepsType]: SimpleKycStep;
};
