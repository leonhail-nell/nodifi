import { navigationItems } from '@/constants/navigation';
import { Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { FloatingNavigation } from '@nodifi/ui';
import { Outlet, ScrollRestoration } from 'react-router-dom';

export const DefaultLayout = () => {
  const { logout } = useAuth();
  const theme = useTheme();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100dvh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <FloatingNavigation logos={theme.palette.branding?.logos} items={navigationItems} onLogout={logout} />
        </Stack>

        <Stack sx={{ height: '100dvh', width: '100%', paddingLeft: { xs: 0, sm: 4 } }}>
          <Outlet />
        </Stack>
      </Stack>

      <ScrollRestoration />
    </Stack>
  );
};
