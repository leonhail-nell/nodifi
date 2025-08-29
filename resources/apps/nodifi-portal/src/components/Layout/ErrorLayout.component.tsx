import { Box, Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ActionBar, BlockNavigation, ErrorBoundary, useEmbed } from '@nodifi/ui';
import { useState } from 'react';
import { actionItems, navigationItems } from '../../constants';

export const ErrorLayout = () => {
  const { logout, user, authenticated } = useAuth();
  const { embed } = useEmbed();
  const [open, setOpen] = useState(true);
  const theme = useTheme();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        {authenticated && !embed && (
          <Stack sx={{ zIndex: 5 }}>
            <BlockNavigation
              logos={theme.palette.branding.logos}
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
          {authenticated && !embed && <ActionBar items={actionItems} navigationControl={() => setOpen(!open)} />}
          <Stack sx={{ overflowY: 'auto', height: '100%' }}>
            <ErrorBoundary />
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
