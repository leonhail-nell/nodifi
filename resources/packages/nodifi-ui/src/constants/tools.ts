import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import CorporateFareOutlined from '@mui/icons-material/CorporateFareOutlined';
import DirectionsCarOutlined from '@mui/icons-material/DirectionsCarOutlined';
import FeedOutlined from '@mui/icons-material/FeedOutlined';
import FormatListBulletedOutlined from '@mui/icons-material/FormatListBulletedOutlined';
import MapsHomeWorkOutlined from '@mui/icons-material/MapsHomeWorkOutlined';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import RequestQuoteOutlined from '@mui/icons-material/RequestQuoteOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';

export const CRMTools = [
  {
    id: 'quoteTool',
    label: `Quotes`,
    link: '/quotes',
    description: 'Run an instant quote for a scenario requiring minimal data or access a loan calculator.',
    icon: RequestQuoteOutlined,
  },
  {
    id: 'glassGuide',
    label: `Glass's Guide`,
    link: '/glass-guide',
    description: 'Get vehicle information and price guides.',
    icon: DirectionsCarOutlined,
  },
  {
    id: 'abnLookup',
    label: 'ABN Lookup',
    link: '/abr/search/abn',
    description: 'Search the Australian Business Register database to find ABN’s and their company details.',
    icon: SearchOutlined,
  },
  {
    id: 'servicingCalculator',
    label: 'Servicing Calculator',
    link: '/servicing-calculator',
    description: 'Quickly identify lender options based on high level application information.',
    icon: CalculateOutlined,
  },
  {
    id: 'equifaxReports',
    label: 'Equifax Reports',
    link: '/equifax',
    description: 'Run a selection of Equifax reports including Apply credit reports PPSR.',
    icon: CorporateFareOutlined,
  },
  {
    id: 'payCalculator',
    label: 'Year to Date Pay Calculator',
    link: '/ytd-calculator',
    description: 'Calculate the gross or net income for an individual based on a single payslip.',
    icon: MonetizationOnOutlined,
  },
  {
    id: 'propertyDevelopment',
    label: 'Property Development Funding Worksheet',
    link: '/property-development-funding-worksheet',
    description: 'A worksheet to help calculate the feasibility of property development projects.',
    icon: MapsHomeWorkOutlined,
  },
  {
    id: 'weightedLease',
    label: 'Weighted Average Lease Calculator',
    link: '/weighted-average-lease-expiry',
    description: 'Work out the WALE either by Income or Area.',
    icon: BusinessOutlined,
  },
  {
    id: 'statementPosition',
    label: 'Statement of Position',
    link: '/statement-of-position',
    description: 'Calculate a Statement of Financial Position for prospective Borrowers or Guarantors.',
    icon: FormatListBulletedOutlined,
  },
  {
    id: 'basProfit',
    label: 'BAS Profit Calculator',
    link: '/bas-calculator',
    description: 'Work through total net income adjusting for Sales/Purchases inclusive or exclusive of GST.',
    icon: FeedOutlined,
  },
];
