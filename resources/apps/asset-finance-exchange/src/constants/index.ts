import AccountCircleOutlinedIcon from '@mui/icons-material/AccountCircleOutlined';
import DashboardOutlinedIcon from '@mui/icons-material/DashboardOutlined';
import ForwardToInboxOutlinedIcon from '@mui/icons-material/ForwardToInboxOutlined';
import HubOutlinedIcon from '@mui/icons-material/HubOutlined';
import NoteAddOutlinedIcon from '@mui/icons-material/NoteAddOutlined';
import SettingsOutlinedIcon from '@mui/icons-material/SettingsOutlined';
import AfxSmallLogo from '../assets/asset-finance-exchange-mini.svg';
import AfxLargeLogo from '../assets/asset-finance-exchange.svg';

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

export const logos = {
  small: AfxSmallLogo,
  large: AfxLargeLogo,
};

export const navigationItems = [
  { route: 'new-referral', label: 'New Referral', icon: ForwardToInboxOutlinedIcon },
  { route: 'create-copilot', label: 'Create Copilot', icon: NoteAddOutlinedIcon },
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
    route: 'company-settings',
    label: 'Company Settings',
    icon: SettingsOutlinedIcon,
  },
  {
    route: 'my-account',
    label: 'My Account',
    icon: AccountCircleOutlinedIcon,
  },
];
