import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import {
  AccountBalanceOutlined,
  AccountTreeOutlined,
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
import { ListItemType, TypeOfLoanTypeWithCommercial } from '..';

export const LoanTypeWithCommercial = {
  ...NodifiEnumValuesAppLoanType,
  CommercialLendingAsset: 'Commercial Lending Asset',
  CommercialLendingUnsecured: 'Commercial Lending Unsecured',
  ConsolidatedGroup: 'Consolidated Group',
};

export const ConsumerNavigationItems = [
  {
    route: '/preferences-and-priorities',
    title: 'Preferences & Priorites',
    icon: BalanceOutlined,
  },
  {
    route: '/people',
    title: 'People',
    icon: PeopleOutline,
  },
  {
    route: '/income',
    title: 'Income',
    icon: AttachMoneyOutlined,
  },
  {
    route: '/assets-liabilites',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: '/expenses',
    title: 'Expenses',
    icon: ReceiptOutlined,
  },
  {
    route: '/references',
    title: 'References',
    icon: FactCheckOutlined,
  },
];

export const CommercialLendingNavigationItems = [
  {
    route: '/enquiry',
    title: 'Enquiry',
    icon: EditNoteOutlined,
  },
  {
    route: '/discovery',
    title: 'Discovery',
    icon: ExploreOutlined,
  },
  {
    route: '/feasability',
    title: 'Feasability',
    icon: BalanceOutlined,
  },
  {
    route: '/scenarios',
    title: 'Scenarios',
    icon: AccountBalanceOutlined,
  },
  {
    route: '/credit-papers',
    title: 'Credit Papers',
    icon: DescriptionOutlined,
  },
];

export const ConsolidatedGroupNavigationItems = [
  {
    route: '/financial-data',
    title: 'Financial Data',
    icon: AttachMoneyOutlined,
  },
  {
    route: '/financial-analysis',
    title: 'Financial Analysis',
    icon: AnalyticsOutlined,
  },
];

export const CommercialAssetNavigationItems = [
  {
    route: '/entity-structure',
    title: 'Entity Structure',
    icon: BusinessOutlined,
  },
  {
    route: '/references',
    title: 'References',
    icon: AttachMoneyOutlined,
  },
];

export const CommercialAssetEntityNavigationItems = [
  {
    route: '/details',
    title: 'Details',
    icon: BusinessOutlined,
  },
  {
    route: '/income',
    title: 'Income',
    icon: AttachMoneyOutlined,
  },
  {
    route: '/assets-liabilities',
    title: 'Assets & Liabilities',
    icon: HouseOutlined,
  },
  {
    route: '/expenses',
    title: 'General Expenses',
    icon: ReceiptOutlined,
  },
  {
    route: '/documents',
    title: 'Documents',
    icon: FolderOpenOutlined,
  },
];

export const CommercialLendingNodeBusinessNavigationItems = [
  {
    route: '/details',
    title: 'Details',
    icon: BusinessOutlined,
  },
  {
    route: '/financial-data',
    title: 'Financial Data',
    icon: AttachMoneyOutlined,
  },
  {
    route: '/financial-analysis',
    title: 'Financial Analysis',
    icon: AnalyticsOutlined,
  },
  {
    route: '/documents',
    title: 'Documents',
    icon: FolderOpenOutlined,
  },
];

export const CommercialLendingNodePeopleNavigationItems = [
  {
    route: '/details',
    title: 'Details',
    icon: BusinessOutlined,
  },
  {
    route: '/assets-liabilities',
    title: 'Assets & Liabilties',
    icon: HouseOutlined,
  },
  {
    route: '/general-expenses',
    title: 'General Expenses',
    icon: ReceiptOutlined,
  },
  {
    route: '/relationships',
    title: 'Relationships',
    icon: AccountTreeOutlined,
  },
  {
    route: '/documents',
    title: 'Documents',
    icon: FolderOpenOutlined,
  },
];

export const ApplicationListItems: Record<TypeOfLoanTypeWithCommercial, ListItemType[]> = {
  [LoanTypeWithCommercial.ConsumerAsset]: ConsumerNavigationItems,
  [LoanTypeWithCommercial.PersonalLoan]: ConsumerNavigationItems,
  [LoanTypeWithCommercial.CommercialLendingAsset]: CommercialLendingNavigationItems,
  [LoanTypeWithCommercial.CommercialLendingUnsecured]: CommercialLendingNavigationItems,
  [LoanTypeWithCommercial.CommercialAsset]: CommercialAssetNavigationItems,
  [LoanTypeWithCommercial.BusinessFunding]: CommercialAssetNavigationItems,
};

export const NodeListItems: Record<TypeOfLoanTypeWithCommercial, Record<string, ListItemType[]>> = {
  [LoanTypeWithCommercial.CommercialAsset]: {
    ['4-1']: CommercialAssetEntityNavigationItems,
    ['5-1']: CommercialAssetEntityNavigationItems.filter((item) => item.route !== '/expenses'),
  },
  [LoanTypeWithCommercial.BusinessFunding]: {
    ['4-1']: CommercialAssetEntityNavigationItems,
    ['5-1']: CommercialAssetEntityNavigationItems.filter((item) => item.route !== '/expenses'),
  },
  [LoanTypeWithCommercial.CommercialLendingAsset]: {
    ['4-1']: CommercialLendingNodePeopleNavigationItems,
    ['5-1']: CommercialLendingNodeBusinessNavigationItems,
  },
  [LoanTypeWithCommercial.CommercialLendingUnsecured]: {
    ['4-1']: CommercialLendingNodePeopleNavigationItems,
    ['5-1']: CommercialLendingNodeBusinessNavigationItems,
  },
};
