import { Box, Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ActionBar, BlockNavigation } from '@nodifi/ui';
import { crmDataFromUser } from '@nodifi/utils';
import { useMemo, useState } from 'react';
import { Outlet } from 'react-router-dom';
import { actionItems, navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout, user } = useAuth();
  const [open, setOpen] = useState(true);
  const theme = useTheme();
  const { isCRM } = useMemo(() => crmDataFromUser(user), [user]);

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        {!isCRM && (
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
          {!isCRM && <ActionBar items={actionItems} navigationControl={() => setOpen(!open)} />}
          <Stack sx={{ overflowY: 'auto', height: '100%' }}>
            <Outlet />
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
