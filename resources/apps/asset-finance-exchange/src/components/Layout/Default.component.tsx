import { CssBaseline, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { MainNavigation } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';
import { logos, navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout } = useAuth();

  return (
    <>
      <CssBaseline />

      <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
        <Stack direction={'row'} flexGrow={1}>
          <Stack sx={{ zIndex: 5 }}>
            <MainNavigation logos={logos} items={navigationItems} onLogout={() => logout()} />
          </Stack>
          <Stack spacing={2} sx={{ flexGrow: 1, pt: '3vh', zIndex: 4 }}>
            <Outlet />
          </Stack>
        </Stack>
      </Stack>
    </>
  );
};
