import { SvgIcon } from '@mui/material';
import {
  EnumsAuState,
  KeyOfEnumsAuState,
  KeyOfNodifiServiceabilityEnumRelationshipStatus,
  KeyOfNodifiServiceabilityEnumResidentialStatus,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
  TypeOfEnumsAuState,
  TypeOfNodifiEnumKindsBusiness,
  TypeOfNodifiEnumKindsPerson,
  TypeOfNodifiServiceabilityEnumRelationshipStatus,
  TypeOfNodifiServiceabilityEnumResidentialStatus,
} from '@nodifi/types';
import { AssetsAndLiabilitiesTypeSelectorValue, LoadingStatus, NodifiIntegrations } from '../constants';

export type featureAccessType =
  | Array<keyof App.Data.UserSettingData | keyof App.Data.FeatureData>
  | keyof App.Data.UserSettingData
  | keyof App.Data.UserFeatureData
  | keyof App.Data.FeatureData;

export type KeyOfTypeOfLoadingStatus = keyof typeof LoadingStatus;
export type TypeOfLoadingStatus = (typeof LoadingStatus)[KeyOfTypeOfLoadingStatus];

export type KeyOfNodifiIntegrations = keyof typeof NodifiIntegrations;
export type TypeOfNodifiIntegrations = (typeof NodifiIntegrations)[KeyOfNodifiIntegrations];

export type HTTP_METHOD = 'GET' | 'POST' | 'PUT' | 'PATCH' | 'DELETE';

export const HTTP_METHODS = {
  GET: 'GET',
  POST: 'POST',
  PUT: 'PUT',
  PATCH: 'PATCH',
  DELETE: 'DELETE',
} as const;

export type ValidationErrorResponse = { errors: Record<string, string[]>; message: string };

export type KeyOfHTTPMethods = keyof typeof HTTP_METHODS;
export type TypeOfHTTPMethods = (typeof HTTP_METHODS)[KeyOfHTTPMethods];

export interface IStep {
  isValid: () => boolean | Promise<boolean | undefined> | void;
  back?: () => void;
  onNext?: () => void;
  nextLabel?: string;
}

export interface FormHandle<T> {
  isValid: () => boolean;
  validate: () => Promise<boolean>;
  getValues: () => T | undefined;
}

export interface Paginator<T> {
  data: T[];
  meta?: PaginatorMeta;
  links?: PaginatorLink[];
}

export interface PaginatorLink {
  url: string | null | undefined;
  label: string;
  active: boolean;
}

export interface PaginatorItem {
  url: string | null | undefined;
  label: string;
  isPage: boolean;
  isActive: boolean;
  isPrevious: boolean;
  isNext: boolean;
  isCurrent: boolean;
  isSeparator: boolean;
}

export interface PaginatorMeta {
  current_page: number;
  first_page_url: string;
  from: number | null;
  last_page: number;
  last_page_url: string | null | undefined;
  next_page_url: string | null | undefined;
  path: string;
  per_page: number;
  prev_page_url: string | null | undefined;
  to: number | null;
  total: number;
  links?: PaginatorLink[];
}

export type PasswordRequiremetTypes = {
  text: string;
  valid: (inputPassword?: string, confirmPassword?: string) => boolean;
};

export type ApplicationFormNavigationButtonProps = {
  label?: string;
  to: string;
};

export interface ApplicationTab {
  label: string;
  route: string;
  icon: typeof SvgIcon;
}

export type Order = 'asc' | 'desc';

export type facetType = 'consumer' | 'commercial';

export interface FacetDetail {
  label: string;
  summary: string;
}

export interface FacetData {
  [key: string]: FacetDetail;
}

export interface Facet {
  'applicant-type': string;
  name: string | null;
  data: FacetData;
}

export type CommercialFacets = Record<string, Facet>;
export type ConsumerFacets = Record<string, Facet>;

export interface Contact {
  name: string;
  type: string;
  email: string;
  phone: string | null;
  position: string | null;
}

export interface LenderResource {
  name: string;
  logo: string;
  categories: string[];
  'applicant-types': string[];
  'loan-types': string[];
  'box-folder-id': string;
  facets: {
    [key in facetType]: CommercialFacets | ConsumerFacets;
  };
  contacts: {
    'Broker Support': Contact[];
    'Customer Support': Contact[];
    Individual: {
      [key: string]: Contact[];
    };
  };
  tags: string[];
}

export interface LenderResourceResponse {
  data: LenderResource[];
}

export type SerivicingCalculatorFormType = {
  applicants: string;
  relationshipStatus: (typeof NodifiServiceabilityEnumRelationshipStatus)[KeyOfNodifiServiceabilityEnumRelationshipStatus];
  dependantCount: string;
  residentialStatus: (typeof NodifiServiceabilityEnumResidentialStatus)[KeyOfNodifiServiceabilityEnumResidentialStatus];
  state: (typeof EnumsAuState)[KeyOfEnumsAuState];
  accommodationExpense?: string;
  creditCardLimit?: string;
  otherLiabilityExpenses?: string;
  generalLivingDeclared?: string;
  ownerOccupiedMortgageBalance?: string;
  netMonthlyTotalIncomePrimaryApplicant: string | null;
  netMonthlyTotalIncomeSecondaryApplicant: string | null;
  netMonthlyTotalIncomeNonBorrowingSpouse: string | null;
  newCommitmentMonthlyPayment: string | null;
};

export type ApplicationInformationFormType = {
  applicants: number;
  relationshipStatus: (typeof NodifiServiceabilityEnumRelationshipStatus)[KeyOfNodifiServiceabilityEnumRelationshipStatus];
  dependantCount: number;
  residentialStatus: (typeof NodifiServiceabilityEnumResidentialStatus)[KeyOfNodifiServiceabilityEnumResidentialStatus];
  state: (typeof EnumsAuState)[KeyOfEnumsAuState];
};

export type ExpensesFormType = {
  accommodationExpense: number | null;
  creditCardLimit: number | null;
  otherLiabilityExpenses: number | null;
  generalLivingDeclared: number | null;
  ownerOccupiedMortgageBalance: number | null;
};

export type IncomeFormType = {
  netMonthlyTotalIncomePrimaryApplicant: number | null;
  netMonthlyTotalIncomeSecondaryApplicant: number | null;
  netMonthlyTotalIncomeNonBorrowingSpouse: number | null;
};

export type MonthlyCommitmentFormType = {
  newCommitmentMonthlyPayment: number | null;
};

export type ServiceabilityCalculatorRequest = {
  applicants?: string;
  relationship_status: TypeOfNodifiServiceabilityEnumRelationshipStatus;
  dependant_count?: string;
  residential_status: TypeOfNodifiServiceabilityEnumResidentialStatus;
  state: TypeOfEnumsAuState;
  accommodation_expense?: string;
  credit_card_limit?: string;
  other_liability_expenses?: string;
  general_living_declared?: string;
  owner_occupied_mortgage_balance?: string;
  net_monthly_total_income_primary_applicant?: string;
  net_monthly_total_income_secondary_applicant?: string;
  net_monthly_total_income_non_borrowing_spouse?: string;
  new_commitment_monthly_payment?: string;
};

export interface errorResponse {
  isError: boolean;
  message?: string;
}

export type ComponentMapperProps = {
  option: AssetsAndLiabilitiesTypeSelectorValue;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  assignedTo: string[];
  assignedToKind: Extract<TypeOfNodifiEnumKindsPerson, '4-1'> | Extract<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  backButtonProps: {
    to: string;
  };
  onSuccess?: () => void;
};

export type AddAssetsAndLiabilitiesComponentMapperFormProps = Pick<
  ComponentMapperProps,
  'applicants' | 'assignedTo' | 'assignedToKind' | 'backButtonProps' | 'onSuccess'
>;
