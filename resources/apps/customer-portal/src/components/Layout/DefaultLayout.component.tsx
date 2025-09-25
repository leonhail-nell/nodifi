import { paths } from '@/routes/paths';
import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import { Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { FloatingNavigation } from '@nodifi/ui';
import { Outlet, ScrollRestoration } from 'react-router-dom';

export const DefaultLayout = () => {
  const { logout } = useAuth();
  const theme = useTheme();

  const navigationItems = [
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

  return (
    <Stack
      direction={'column'}
      sx={{ display: 'flex', minHeight: ['100dvh', '-webkit-fill-available', '100vh'], width: '100%' }}
    >
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <FloatingNavigation logos={theme.palette.branding?.logos} items={navigationItems} onLogout={logout} />
        </Stack>

        <Stack
          sx={{ height: ['100dvh', '-webkit-fill-available', '100vh'], width: '100%', paddingLeft: { xs: 0, sm: 4 } }}
        >
          <Outlet />
        </Stack>
      </Stack>

      <ScrollRestoration />
    </Stack>
  );
};
