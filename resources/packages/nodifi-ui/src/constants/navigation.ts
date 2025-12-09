import AccountBalanceOutlined from '@mui/icons-material/AccountBalanceOutlined';
import AnalyticsOutlined from '@mui/icons-material/AnalyticsOutlined';
import AttachMoneyOutlined from '@mui/icons-material/AttachMoneyOutlined';
import BalanceOutlined from '@mui/icons-material/BalanceOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import EditNoteOutlined from '@mui/icons-material/EditNoteOutlined';
import ExploreOutlined from '@mui/icons-material/ExploreOutlined';
import FactCheckOutlined from '@mui/icons-material/FactCheckOutlined';
import HouseOutlined from '@mui/icons-material/HouseOutlined';
import PeopleOutline from '@mui/icons-material/PeopleOutline';
import PersonOutline from '@mui/icons-material/PersonOutline';
import PriceCheckOutlinedIcon from '@mui/icons-material/PriceCheckOutlined';
import ReceiptOutlined from '@mui/icons-material/ReceiptOutlined';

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
  {
    route: 'individual/guarantor',
    title: 'Guarantor',
    icon: PriceCheckOutlinedIcon,
  },
];

export const CommercialLendingNavigationItems = [
  {
    route: 'commercial/enquiry',
    title: 'Enquiry',
    icon: EditNoteOutlined,
  },
  {
    route: 'commercial/discovery',
    title: 'Discovery',
    icon: ExploreOutlined,
  },
  {
    route: 'commercial/feasibility',
    title: 'Feasibility',
    icon: BalanceOutlined,
  },
  {
    route: 'commercial/scenarios',
    title: 'Scenarios',
    icon: AccountBalanceOutlined,
  },
  {
    route: 'commercial/credit-papers',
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
    icon: PersonOutline,
  },
  {
    route: 'business-details',
    title: 'Business Details',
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
