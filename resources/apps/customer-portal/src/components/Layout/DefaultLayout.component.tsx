import { navigationItems } from '@/constants/navigation';
import { Stack, useMediaQuery, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { FloatingNavigation, SystemNotificationsBanner } from '@nodifi/ui';
import { Outlet, ScrollRestoration } from 'react-router';

export const DefaultLayout = () => {
  const { logout } = useAuth();
  const theme = useTheme();
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <FloatingNavigation logos={theme.palette.branding?.logos} items={navigationItems} onLogout={logout} />
        </Stack>

        <Stack
          sx={[
            {
              flexGrow: 1,
              zIndex: 4,
              overflow: 'hidden',
              height: '100dvh',
            },
            isMobile && {
              pt: 5,
            },
          ]}
        >
          <SystemNotificationsBanner />

          <Stack
            direction={'row'}
            sx={{
              overflowY: 'auto',
              height: '100%',
              '> *': { width: '100%' },
            }}
          >
            <Outlet />
          </Stack>
        </Stack>
      </Stack>

      <ScrollRestoration />
    </Stack>
  );
};
