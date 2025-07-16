import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ActionBar, BlockNavigation, useEmbed } from '@nodifi/ui';
import { useMemo, useState } from 'react';
import { Outlet } from 'react-router-dom';
import { actionItems, navigationItems, nodifiLogos } from '../../constants';

export const DefaultLayout = () => {
  const { logout } = useAuth();
  const [open, setOpen] = useState(true);
  const { isContext } = useEmbed();

  const showNavigation = useMemo(() => {
    return !isContext('mycrm') && !isContext('salesforce');
  }, [isContext]);

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        {showNavigation && (
          <Stack sx={{ zIndex: 5 }}>
            <BlockNavigation
              logos={nodifiLogos}
              items={navigationItems}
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
          {showNavigation && <ActionBar items={actionItems} navigationControl={() => setOpen(!open)} />}
          <Stack sx={{ overflowY: 'auto', height: '100%' }}>
            <Outlet />
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
