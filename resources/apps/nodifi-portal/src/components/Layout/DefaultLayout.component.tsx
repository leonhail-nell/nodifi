import { Alert, Box, Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ActionBar, ApplicationBar, BlockNavigation, useRouteHandle } from '@nodifi/ui';
import { Outlet } from 'react-router';
import { actionItems, navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout, user } = useAuth();
  const { showApplicationBar, showActionBar, showNavigation } = useRouteHandle();

  const theme = useTheme();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100dvh', width: '100%' }}>
      <Alert severity="warning" sx={{ fontWeight: 'light' }}>
        <strong>Notice:</strong> We&apos;re currently experiencing intermittent issues with our document and eSign
        provider. Some requests may be delayed or temporarily unavailable. We appreciate your patience as we work with
        our provider to resolve this.
      </Alert>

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
          {showActionBar && <ActionBar items={actionItems(user)} />}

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
