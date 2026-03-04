import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import CorporateFareOutlined from '@mui/icons-material/CorporateFareOutlined';
import DirectionsCarOutlined from '@mui/icons-material/DirectionsCarOutlined';
import FeedOutlined from '@mui/icons-material/FeedOutlined';
import FormatListBulletedOutlined from '@mui/icons-material/FormatListBulletedOutlined';
import MapsHomeWorkOutlined from '@mui/icons-material/MapsHomeWorkOutlined';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { SvgIcon } from '@mui/material';

export interface CRMTool {
  id: string;
  label: string;
  link: string;
  description: string;
  icon: typeof SvgIcon;
  category: 'asset' | 'commercial';
}

export const CRMTools: CRMTool[] = [
  {
    id: 'equifaxReports',
    label: 'Equifax Reports',
    link: '/equifax',
    description: 'Run a selection of Equifax reports including Apply credit reports PPSR.',
    icon: CorporateFareOutlined,
    category: 'asset',
  },
  {
    id: 'abnLookup',
    label: 'ABN Lookup',
    link: '/abr/search/abn',
    description: 'Search the Australian Business Register database to find ABN\u2019s and their company details.',
    icon: SearchOutlined,
    category: 'asset',
  },
  {
    id: 'autograb',
    label: 'AutoGrab',
    link: '/autograb',
    description: 'Get vehicle information and price guides.',
    icon: DirectionsCarOutlined,
    category: 'asset',
  },
  {
    id: 'servicingCalculator',
    label: 'Servicing Calculator',
    link: '/servicing-calculator',
    description: 'Quickly identify lender options based on high level application information.',
    icon: CalculateOutlined,
    category: 'asset',
  },
  {
    id: 'payCalculator',
    label: 'Year to Date Pay Calculator',
    link: '/ytd-calculator',
    description: 'Calculate the gross or net income for an individual based on a single payslip.',
    icon: MonetizationOnOutlined,
    category: 'asset',
  },
  {
    id: 'propertyDevelopment',
    label: 'Property Development Funding Worksheet',
    link: '/property-development-funding-worksheet',
    description: 'A worksheet to help calculate the feasibility of property development projects.',
    icon: MapsHomeWorkOutlined,
    category: 'commercial',
  },
  {
    id: 'weightedLease',
    label: 'Weighted Average Lease Calculator',
    link: '/weighted-average-lease-expiry',
    description: 'Work out the WALE either by Income or Area.',
    icon: BusinessOutlined,
    category: 'commercial',
  },
  {
    id: 'statementPosition',
    label: 'Statement of Position',
    link: '/statement-of-position',
    description: 'Calculate a Statement of Financial Position for prospective Borrowers or Guarantors.',
    icon: FormatListBulletedOutlined,
    category: 'commercial',
  },
  {
    id: 'basProfit',
    label: 'BAS Profit Calculator',
    link: '/bas-calculator',
    description: 'Work through total net income adjusting for Sales/Purchases inclusive or exclusive of GST.',
    icon: FeedOutlined,
    category: 'commercial',
  },
];
