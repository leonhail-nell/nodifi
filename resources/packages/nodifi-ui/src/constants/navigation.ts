import { ListItemType } from '@/components';
import {
  NodifiEnumApplicantType,
  NodifiEnumKindsBusiness,
  NodifiEnumValuesApplicationType,
  TypeOfEnumsKind,
  TypeOfNodifiEnumApplicantType,
  TypeOfNodifiEnumValuesApplicationType,
} from '@/types/enums';
import {
  AccountBalanceOutlined,
  AnalyticsOutlined,
  AttachMoneyOutlined,
  BalanceOutlined,
  BusinessOutlined,
  DescriptionOutlined,
  EditNoteOutlined,
  ExploreOutlined,
  FactCheckOutlined,
  HouseOutlined,
  PeopleOutline,
  ReceiptOutlined,
} from '@mui/icons-material';

export const ApplicationCategory = (
  applicantType?: TypeOfNodifiEnumApplicantType | null,
  type?: TypeOfNodifiEnumValuesApplicationType | null
): string => {
  if (type === NodifiEnumValuesApplicationType.CommercialLending) {
    return 'Commercial';
  }

  return applicantType === NodifiEnumApplicantType.Business ? 'Business' : 'Individual';
};

export const IndividualNavigationItems = [
  {
    route: 'individual/preferences-and-priorities',
    title: 'Preferences & Priorities',
    icon: BalanceOutlined,
  },
  {
    route: 'individual/people',
    title: 'People',
    icon: PeopleOutline,
  },
  {
    route: 'individual/income',
    title: 'Income',
    icon: AttachMoneyOutlined,
  },
  {
    route: 'individual/assets-and-liabilities',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: 'individual/expenses',
    title: 'Expenses',
    icon: ReceiptOutlined,
  },
  {
    route: 'individual/references',
    title: 'References',
    icon: FactCheckOutlined,
  },
];

export const CommercialLendingNavigationItems = [
  {
    route: 'commercial-lending/enquiry',
    title: 'Enquiry',
    icon: EditNoteOutlined,
  },
  {
    route: 'commercial-lending/discovery',
    title: 'Discovery',
    icon: ExploreOutlined,
  },
  {
    route: 'commercial-lending/feasibility',
    title: 'Feasibility',
    icon: BalanceOutlined,
  },
  {
    route: 'commercial-lending/scenarios',
    title: 'Scenarios',
    icon: AccountBalanceOutlined,
  },
  {
    route: 'commercial-lending/credit-papers',
    title: 'Credit Papers',
    icon: DescriptionOutlined,
  },
];

export const ConsolidatedGroupNavigationItems = [
  {
    route: 'financial-data',
    title: 'Financial Data',
    icon: AttachMoneyOutlined,
  },
  {
    route: 'financial-analysis',
    title: 'Financial Analysis',
    icon: AnalyticsOutlined,
  },
];

export const BusinessNavigationItems = [
  {
    route: 'business/entity-structure',
    title: 'Entity Structure',
    icon: BusinessOutlined,
  },
  {
    route: 'business/references',
    title: 'References',
    icon: AttachMoneyOutlined,
  },
];

export const BusinessEntityNavigationItems = [
  {
    route: 'details',
    title: 'Details',
    icon: BusinessOutlined,
  },
  {
    route: 'income',
    title: 'Income',
    icon: AttachMoneyOutlined,
  },
  {
    route: 'assets-and-liabilities',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: 'expenses',
    title: 'Expenses',
    icon: ReceiptOutlined,
  },
];

export const CommercialLendingNodeBusinessNavigationItems = [
  {
    route: 'details',
    title: 'Details',
    icon: BusinessOutlined,
  },
  {
    route: 'financial-data',
    title: 'Financial Data',
    icon: AttachMoneyOutlined,
  },
  {
    route: 'financial-analysis',
    title: 'Financial Analysis',
    icon: AnalyticsOutlined,
  },
];

export const CommercialLendingNodePeopleNavigationItems = [
  {
    route: 'details',
    title: 'Details',
    icon: BusinessOutlined,
  },
  {
    route: 'income',
    title: 'Income',
    icon: AttachMoneyOutlined,
  },
  {
    route: 'assets-and-liabilities',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: 'expenses',
    title: 'Expenses',
    icon: ReceiptOutlined,
  },
];

export const ApplicationNavigationItems = (
  applicantType: TypeOfNodifiEnumApplicantType | null,
  isCommercial: boolean,
  type: TypeOfNodifiEnumValuesApplicationType | null
): ListItemType[] => {
  if (type === NodifiEnumValuesApplicationType.CommercialLending) {
    return CommercialLendingNavigationItems;
  }

  if (applicantType === NodifiEnumApplicantType.Person && isCommercial === false) {
    return IndividualNavigationItems;
  }

  if (applicantType === NodifiEnumApplicantType.Person && isCommercial === true) {
    return IndividualNavigationItems.filter((item) => !['individual/preferences-and-priorities'].includes(item.route));
  }

  if (applicantType === NodifiEnumApplicantType.Business) {
    return BusinessNavigationItems;
  }

  throw new Error('Invalid application type');
};

export const NodeNavigationItems = (
  type: TypeOfNodifiEnumValuesApplicationType,
  entityParentKindId: Extract<TypeOfEnumsKind, '4-1' | '5-1'>,
  applicantType?: TypeOfNodifiEnumApplicantType | null
): ListItemType[] => {
  if (type === NodifiEnumValuesApplicationType.CommercialLending) {
    return entityParentKindId === NodifiEnumKindsBusiness.Business
      ? CommercialLendingNodeBusinessNavigationItems
      : CommercialLendingNodePeopleNavigationItems;
  }

  if (applicantType === NodifiEnumApplicantType.Business) {
    return entityParentKindId === NodifiEnumKindsBusiness.Business
      ? BusinessEntityNavigationItems.filter((item) => !['expenses'].includes(item.route))
      : BusinessEntityNavigationItems;
  }

  return [];
};

export const ExitApplicationTo = (guid: string, type?: TypeOfNodifiEnumValuesApplicationType | null) => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialLending:
      return '/credit-paper';
    default:
      return `/v2/applications/${guid}/loan-details`;
  }
};
