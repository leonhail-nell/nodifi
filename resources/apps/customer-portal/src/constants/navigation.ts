import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';

export const navigationItems = [
  {
    route: paths.applications.path,
    label: 'My Applications',
    icon: SummarizeOutlined,
  },
  {
    route: paths.accountSettings.path,
    label: 'My Account',
    icon: AccountCircleOutlined,
  },
];
