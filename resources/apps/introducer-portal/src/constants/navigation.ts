import { paths } from '@/routes/paths';
import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';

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
