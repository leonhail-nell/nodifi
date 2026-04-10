import { Box, Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  ActionBar,
  ApplicationBar,
  BlockNavigation,
  SystemNotificationsBanner,
  useGetSystemNotifications,
  useRouteHandle,
} from '@nodifi/ui';
import { Outlet, useNavigate } from 'react-router';
import { actionItems, navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout, user } = useAuth();
  const { showApplicationBar, showActionBar, showNavigation } = useRouteHandle();
  const { data: notifications = [] } = useGetSystemNotifications();
  const navigate = useNavigate();

  const theme = useTheme();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100dvh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        {showNavigation && (
          <Stack sx={{ zIndex: 5 }}>
            <BlockNavigation
              logos={theme.palette.branding?.logos}
              items={navigationItems(user)}
              footer={
                <Box
                  component="img"
                  src={`${import.meta.env.VITE_S3_URL}/img/powered-by-nodifi.svg`}
                  alt={'sidebar-logo'}
                  alignSelf={'flex-start'}
                />
              }
              onLogout={logout}
            />
          </Stack>
        )}

        <Stack sx={{ flexGrow: 1, zIndex: 4, overflow: 'hidden', height: '100dvh' }}>
          <SystemNotificationsBanner />

          {showActionBar && (
            <ActionBar
              items={actionItems(user)}
              notificationCount={notifications.length}
              onNotificationClick={() => navigate(paths.systemNotices.href())}
            />
          )}

          <Stack
            id={'outletContainer'}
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
