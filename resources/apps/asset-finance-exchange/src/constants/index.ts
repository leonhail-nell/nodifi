import AccountCircleOutlinedIcon from '@mui/icons-material/AccountCircleOutlined';
import DashboardOutlinedIcon from '@mui/icons-material/DashboardOutlined';
import ForwardToInboxOutlinedIcon from '@mui/icons-material/ForwardToInboxOutlined';
import HubOutlinedIcon from '@mui/icons-material/HubOutlined';
import NoteAddOutlinedIcon from '@mui/icons-material/NoteAddOutlined';

export const availabilityTypes = {
  open: 'Open',
  closed: 'Closed',
} as const;

export const ApplicationLayoutEvent = {
  HideNavigation: 'hide-inertia-navigation',
} as const;

export const NodifiIntegrations = {
  salesforce: 'salesforce',
  mycrm: 'mycrm',
  nodifi: 'nodifi',
} as const;

export const navigationItems = [
  { route: 'new-referral', label: 'New Referral', icon: ForwardToInboxOutlinedIcon },
  { route: 'create-copilot', label: 'Create Co-Pilot', icon: NoteAddOutlinedIcon },
  {
    route: 'dashboard',
    label: 'Dashboard',
    icon: DashboardOutlinedIcon,
  },
  {
    route: 'marketplace',
    label: 'Marketplace',
    icon: HubOutlinedIcon,
  },
  {
    route: 'my-account',
    label: 'My Account',
    icon: AccountCircleOutlinedIcon,
  },
];

export const afxLogos = {
  small: {
    light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
  },
  large: {
    light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-light.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-dark.svg`,
  },
} as const;
