import { ListItemType } from '@/components';
import { NodifiEnumValuesApplicationType, TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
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
  FolderOpenOutlined,
  HouseOutlined,
  PeopleOutline,
  ReceiptOutlined,
} from '@mui/icons-material';

export const ConsumerNavigationItems = [
  {
    route: 'preferences-and-priorities',
    title: 'Preferences & Priorites',
    icon: BalanceOutlined,
  },
  {
    route: 'people',
    title: 'People',
    icon: PeopleOutline,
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
  {
    route: 'references',
    title: 'References',
    icon: FactCheckOutlined,
  },
];

export const CommercialLendingNavigationItems = [
  {
    route: 'enquiry',
    title: 'Enquiry',
    icon: EditNoteOutlined,
  },
  {
    route: 'discovery',
    title: 'Discovery',
    icon: ExploreOutlined,
  },
  {
    route: 'feasibility',
    title: 'Feasibility',
    icon: BalanceOutlined,
  },
  {
    route: 'scenarios',
    title: 'Scenarios',
    icon: AccountBalanceOutlined,
  },
  {
    route: 'credit-papers',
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

export const CommercialAssetNavigationItems = [
  {
    route: 'entity-structure',
    title: 'Entity Structure',
    icon: BusinessOutlined,
  },
  {
    route: 'references',
    title: 'References',
    icon: AttachMoneyOutlined,
  },
];

export const CommercialAssetEntityNavigationItems = [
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
    route: 'assets-liabilities',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: 'expenses',
    title: 'General Expenses',
    icon: ReceiptOutlined,
  },
  {
    route: 'documents',
    title: 'Documents',
    icon: FolderOpenOutlined,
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
];

export const filterForBusiness = (node: string, navigationItems: ListItemType[]) => {
  if (node === '5-1') {
    return navigationItems.filter((item) => item.route !== '/expenses');
  }

  return navigationItems;
};

export const ApplicationNavigationItems = (type: TypeOfNodifiEnumValuesApplicationType): ListItemType[] => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
      return CommercialAssetNavigationItems;
    case NodifiEnumValuesApplicationType.CommercialLending:
      return CommercialLendingNavigationItems;
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    default:
      return ConsumerNavigationItems;
  }
};

export const NodeNavigationItems = (type: TypeOfNodifiEnumValuesApplicationType, node: string): ListItemType[] => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
      return filterForBusiness(node, CommercialAssetEntityNavigationItems);
    case NodifiEnumValuesApplicationType.CommercialLending:
      switch (node) {
        case '5-1':
          return CommercialLendingNodeBusinessNavigationItems;
        case '4-1':
        default:
          return CommercialLendingNodePeopleNavigationItems;
      }
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    default:
      return ConsumerNavigationItems;
  }
};

export const ExitApplicationTo = (type?: TypeOfNodifiEnumValuesApplicationType | null) => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialLending:
      return '/credit-paper';
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    default:
      return '/applications/drafts';
  }
};
