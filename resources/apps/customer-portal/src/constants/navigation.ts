import { paths } from '@/routes/paths';
import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';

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
