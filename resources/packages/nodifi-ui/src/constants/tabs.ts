import BalanceOutlined from '@mui/icons-material/BalanceOutlined';
import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import CalendarMonth from '@mui/icons-material/CalendarMonth';
import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import FolderOpenOutlined from '@mui/icons-material/FolderOpenOutlined';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import GroupsOutlined from '@mui/icons-material/GroupsOutlined';
import HandshakeOutlined from '@mui/icons-material/HandshakeOutlined';
import HistoryOutlined from '@mui/icons-material/HistoryOutlined';
import HomeOutlined from '@mui/icons-material/HomeOutlined';
import LanOutlined from '@mui/icons-material/LanOutlined';
import Notes from '@mui/icons-material/Notes';
import NotesOutlined from '@mui/icons-material/NotesOutlined';
import PlaylistAddCheckCircleOutlined from '@mui/icons-material/PlaylistAddCheckCircleOutlined';
import RequestQuoteOutlined from '@mui/icons-material/RequestQuoteOutlined';
import SendOutlinedIcon from '@mui/icons-material/SendOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import Wallet from '@mui/icons-material/Wallet';
import { DetailsTab } from '../types';

export const IndividualTabs: DetailsTab[] = [
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: Notes,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: Wallet,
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
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
  },
];

export const BusinessTabs: DetailsTab[] = [
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: Notes,
  },
  {
    label: 'Entities',
    route: 'entities',
    icon: LanOutlined,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: Wallet,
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
];

export const CommercialTabs: DetailsTab[] = [
  {
    label: 'Entities',
    route: 'entities',
    icon: LanOutlined,
  },
  {
    label: 'Feasibility',
    route: 'feasibility',
    icon: BalanceOutlined,
  },
  {
    label: 'Credit Papers',
    route: 'credit-papers',
    icon: DescriptionOutlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
];

export const PrimaryScenarioDetailsTabs: DetailsTab[] = [
  {
    label: 'Scenario',
    route: 'primary-scenario-details',
    icon: PlaylistAddCheckCircleOutlined,
  },
];

export const AmortisationTabs: DetailsTab[] = [
  {
    label: 'Amortisation',
    route: 'amortisation',
    icon: CalendarMonth,
  },
];

export const ApiSubmissionsTabs: DetailsTab[] = [
  {
    route: 'api-submissions',
    label: 'API Submissions',
    icon: SendOutlinedIcon,
  },
];

export const individualsTabs: DetailsTab[] = [
  {
    label: 'Home',
    route: 'home',
    icon: HomeOutlined,
  },
  {
    label: 'Introducer',
    route: 'introducer',
    icon: ForwardToInbox,
  },
  {
    label: 'Relationships',
    route: 'relationships',
    icon: HandshakeOutlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Marketing',
    route: 'marketing',
    icon: CampaignOutlined,
  },
  {
    label: 'Audit',
    route: 'audit',
    icon: HistoryOutlined,
  },
];

export const organisationsTabs: DetailsTab[] = [
  {
    label: 'Home',
    route: 'home',
    icon: HomeOutlined,
  },
  {
    label: 'Introducer',
    route: 'introducer',
    icon: ForwardToInbox,
  },
  {
    label: 'Entity Structure',
    route: 'entity-structure',
    icon: LanOutlined,
  },
  {
    label: 'Relationships',
    route: 'relationships',
    icon: HandshakeOutlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Audit',
    route: 'audit',
    icon: HistoryOutlined,
  },
];

export const GroupsTabs: DetailsTab[] = [
  {
    label: 'Overview',
    route: 'overview',
    icon: NotesOutlined,
  },
  {
    label: 'Members',
    route: 'members',
    icon: GroupsOutlined,
  },
];
