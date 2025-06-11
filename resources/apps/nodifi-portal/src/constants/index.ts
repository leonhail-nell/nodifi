import BuildOutlinedIcon from '@mui/icons-material/BuildOutlined';
import FolderOutlinedIcon from '@mui/icons-material/FolderOutlined';
import ForwardToInboxOutlinedIcon from '@mui/icons-material/ForwardToInboxOutlined';
import RequestQuoteOutlinedIcon from '@mui/icons-material/RequestQuoteOutlined';
import SchoolOutlinedIcon from '@mui/icons-material/SchoolOutlined';
import SettingsOutlinedIcon from '@mui/icons-material/SettingsOutlined';

export const navigationItems = [
  { route: 'applications', label: 'Applications', icon: FolderOutlinedIcon },
  { route: 'afx-referrals', label: 'AFX Referrals', icon: ForwardToInboxOutlinedIcon },
  {
    route: 'quotes',
    label: 'Quotes',
    icon: RequestQuoteOutlinedIcon,
  },
  {
    route: 'broker-hub',
    label: 'Broker Hub',
    icon: SchoolOutlinedIcon,
  },
  {
    route: 'tools',
    label: 'Tools',
    icon: BuildOutlinedIcon,
  },
  {
    route: 'system-management',
    label: 'System Management',
    icon: SettingsOutlinedIcon,
  },
];

export const actionItems = [
  {
    route: 'application',
    label: 'Application',
    icon: FolderOutlinedIcon,
  },
  {
    route: 'quote',
    label: 'Quote',
    icon: RequestQuoteOutlinedIcon,
  },
  {
    route: 'new-referral',
    label: "New Tick'n'Flick Referral",
    icon: ForwardToInboxOutlinedIcon,
  },
];

export const nodifiLogos = {
  small: {
    light: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
  },
  large: {
    light: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`,
  },
} as const;
