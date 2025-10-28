import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';

export const navigationItems = [
  {
    route: paths.newReferral.path,
    label: 'Tick n Flick Referral',
    icon: ForwardToInboxOutlined,
  },
  {
    route: paths.dashboard.path,
    label: 'Dashboard',
    icon: DashboardOutlined,
  },
  {
    route: paths.accountSettings.path,
    label: 'My Account',
    icon: AccountCircleOutlined,
  },
];
