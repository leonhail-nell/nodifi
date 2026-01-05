import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import FolderOpenOutlined from '@mui/icons-material/FolderOpenOutlined';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import GroupsOutlined from '@mui/icons-material/GroupsOutlined';
import HandshakeOutlined from '@mui/icons-material/HandshakeOutlined';
import HistoryOutlined from '@mui/icons-material/HistoryOutlined';
import HomeOutlined from '@mui/icons-material/HomeOutlined';
import LanOutlined from '@mui/icons-material/LanOutlined';
import NotesOutlined from '@mui/icons-material/NotesOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { NodifiEnumKindsBusiness } from '@nodifi/types';
import { ApplicationTab } from '../types';

export const IndividualsTabs: ApplicationTab[] = [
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

export const OrganisationsTabs: ApplicationTab[] = [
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

export const BusinessTypes = {
  [NodifiEnumKindsBusiness.Business]: 'Business',
  [NodifiEnumKindsBusiness.Company]: 'Company',
  [NodifiEnumKindsBusiness.Partnership]: 'Partnership',
  [NodifiEnumKindsBusiness.Trust]: 'Trust',
} as const;

export const GroupsTabs: ApplicationTab[] = [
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
