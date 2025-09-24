import { paths } from '@/routes/paths';
import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import { Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { FloatingNavigation } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

export const DefaultLayout = () => {
  const { logout } = useAuth();
  const theme = useTheme();

  const navigationItems = [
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

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <FloatingNavigation logos={theme.palette.branding?.logos} items={navigationItems} onLogout={logout} />
        </Stack>

        <Stack sx={{ flexGrow: 1, zIndex: 4, overflow: 'hidden' }}>
          <Outlet />
        </Stack>
      </Stack>
    </Stack>
  );
};
