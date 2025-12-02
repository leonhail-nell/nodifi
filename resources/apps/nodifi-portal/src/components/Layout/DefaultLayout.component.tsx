import { Box, Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ActionBar, ApplicationBar, BlockNavigation, useRouteHandle } from '@nodifi/ui';
import { useState } from 'react';
import { Outlet } from 'react-router';
import { actionItems, navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout, user } = useAuth();
  const [open, setOpen] = useState(true);
  const theme = useTheme();
  const { showApplicationBar, showActionBar, showNavigation } = useRouteHandle();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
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
              open={open}
              onLogout={() => logout()}
            />
          </Stack>
        )}

        <Stack sx={{ flexGrow: 1, zIndex: 4, overflow: 'hidden', height: '100vh' }}>
          {showActionBar && <ActionBar items={actionItems} navigationControl={() => setOpen(!open)} />}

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
