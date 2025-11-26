import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import CalendarMonthOutlined from '@mui/icons-material/CalendarMonthOutlined';
import DataObjectOutlined from '@mui/icons-material/DataObjectOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import EmojiEventsOutlined from '@mui/icons-material/EmojiEventsOutlined';
import EngineeringOutlined from '@mui/icons-material/EngineeringOutlined';
import ExploreOutlined from '@mui/icons-material/ExploreOutlined';
import FolderOpenOutlined from '@mui/icons-material/FolderOpenOutlined';
import NotesOutlined from '@mui/icons-material/NotesOutlined';
import RequestQuoteOutlined from '@mui/icons-material/RequestQuoteOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import WalletOutlined from '@mui/icons-material/WalletOutlined';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { ApplicationTab } from '../types';

interface DealSummaryTabs {
  mainTabs: ApplicationTab[];
  subTabs: ApplicationTab[];
}

const DealsSummaryTabsForNewDeal: ApplicationTab[] = [
  {
    label: 'Enquiry Summary',
    route: 'enquiry-summary',
    icon: ExploreOutlined,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: WalletOutlined,
  },
  {
    label: 'Application',
    route: 'application',
    icon: DescriptionOutlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
  },
  {
    label: 'Data',
    route: 'data',
    icon: DataObjectOutlined,
  },
];

const DealsSummaryTabs: ApplicationTab[] = [
  {
    label: 'Summary',
    route: 'summary',
    icon: SummarizeOutlined,
  },
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: NotesOutlined,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: WalletOutlined,
  },
  {
    label: 'Servicing',
    route: 'servicing',
    icon: CalculateOutlined,
  },
  {
    label: 'Application',
    route: 'application',
    icon: DescriptionOutlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
  },
  {
    label: 'Amortisation',
    route: 'amortisation',
    icon: CalendarMonthOutlined,
  },
  {
    label: 'Data',
    route: 'data',
    icon: DataObjectOutlined,
  },
];

export const useDealSummaryTabs = (): DealSummaryTabs => {
  // TODO: this will be get on this hook useApplication
  const applicationStatus = NodifiEnumValuesApplicationStatus.New;

  const subTabs = [
    {
      label: 'Deal Summary',
      route: 'deal-summary',
      icon: EmojiEventsOutlined,
    },
    {
      label: 'Opportunity Summary',
      route: 'opportunity-summary',
      icon: EngineeringOutlined,
    },
    {
      label: 'Enquiry Summary',
      route: 'enquiry-summary',
      icon: ExploreOutlined,
    },
  ];

  return {
    mainTabs:
      applicationStatus === NodifiEnumValuesApplicationStatus.New ? DealsSummaryTabsForNewDeal : DealsSummaryTabs,
    subTabs: applicationStatus === NodifiEnumValuesApplicationStatus.New ? [] : subTabs,
  };
};
