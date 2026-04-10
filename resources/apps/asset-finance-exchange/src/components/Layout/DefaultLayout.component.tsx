import { Stack, useMediaQuery, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ApplicationBar, FloatingNavigation, SystemNotificationsBanner, useRouteHandle } from '@nodifi/ui';
import { Outlet } from 'react-router';
import { navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout } = useAuth();
  const { showApplicationBar } = useRouteHandle();
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));
  const theme = useTheme();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <FloatingNavigation
            logos={theme.palette.branding?.logos}
            pattern={`${import.meta.env.VITE_S3_URL}/img/x-graphic.svg`}
            gradient={{
              to: '#041817',
              from: '#073433',
            }}
            items={navigationItems}
            onLogout={logout}
          />
        </Stack>

        <Stack
          sx={[
            { flexGrow: 1, zIndex: 4, overflow: 'hidden', height: '100dvh' },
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

            {showApplicationBar && <ApplicationBar />}
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
