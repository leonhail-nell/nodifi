import { ListItemType } from '@/components';
import {
  NodifiEnumKindsBusiness,
  NodifiEnumValuesApplicationType,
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

export const ApplicationCategory = (type?: TypeOfNodifiEnumValuesApplicationType | null): string => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
      return 'Business';
    case NodifiEnumValuesApplicationType.CommercialLending:
      return 'Commercial';
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
      return 'Individual';
    default:
      return '';
  }
};

export const ConsumerNavigationItems = [
  {
    route: 'consumer-asset/preferences-and-priorities',
    title: 'Preferences & Priorities',
    icon: BalanceOutlined,
  },
  {
    route: 'consumer-asset/people',
    title: 'People',
    icon: PeopleOutline,
  },
  {
    route: 'consumer-asset/income',
    title: 'Income',
    icon: AttachMoneyOutlined,
  },
  {
    route: 'consumer-asset/assets-and-liabilities',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: 'consumer-asset/expenses',
    title: 'Expenses',
    icon: ReceiptOutlined,
  },
  {
    route: 'consumer-asset/references',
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

export const CommercialAssetNavigationItems = [
  {
    route: 'commercial-asset/entity-structure',
    title: 'Entity Structure',
    icon: BusinessOutlined,
  },
  {
    route: 'commercial-asset/references',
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
];

export const ApplicationNavigationItems = (type: TypeOfNodifiEnumValuesApplicationType): ListItemType[] => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
      return CommercialAssetNavigationItems;
    case NodifiEnumValuesApplicationType.CommercialLending:
      return CommercialLendingNavigationItems;
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    default:
      return NodifiEnumValuesApplicationType.CommercialSoleTrader === type ||
        NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage === type
        ? ConsumerNavigationItems.filter((item) => !['consumer-asset/preferences-and-priorities'].includes(item.route))
        : ConsumerNavigationItems;
  }
};

export const NodeNavigationItems = (
  type: TypeOfNodifiEnumValuesApplicationType,
  entityParentKindId: '4-1' | '5-1'
): ListItemType[] => {
  switch (type) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
      return entityParentKindId === NodifiEnumKindsBusiness.Business
        ? CommercialAssetEntityNavigationItems.filter((item) => !['expenses'].includes(item.route))
        : CommercialAssetEntityNavigationItems;
    case NodifiEnumValuesApplicationType.CommercialLending:
      return entityParentKindId === NodifiEnumKindsBusiness.Business
        ? CommercialLendingNodeBusinessNavigationItems
        : CommercialLendingNodePeopleNavigationItems;
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    default:
      return [];
  }
};

export const ExitApplicationTo = (guid: string, type?: TypeOfNodifiEnumValuesApplicationType | null) => {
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
      return `/v2/applications/${guid}/loan-details`;
  }
};
