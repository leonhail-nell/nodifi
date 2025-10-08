import { Stack, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ErrorBoundary, FloatingNavigation } from '@nodifi/ui';
import { navigationItems } from '../../constants';

export const ErrorLayout = () => {
  const { logout, authenticated } = useAuth();
  const theme = useTheme();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        {authenticated && (
          <Stack sx={{ zIndex: 5 }}>
            <FloatingNavigation
              logos={theme.palette.branding?.logos}
              pattern={`${import.meta.env.VITE_S3_URL}/img/x-graphic.svg`}
              gradient={{
                to: '#041817',
                from: '#073433',
              }}
              items={navigationItems}
              onLogout={() => logout()}
            />
          </Stack>
        )}
        <Stack sx={{ flexGrow: 1, zIndex: 4, overflow: 'hidden', height: '100vh' }}>
          <Stack sx={{ overflowY: 'auto', height: '100%' }}>
            <ErrorBoundary />
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
