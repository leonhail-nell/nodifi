import { Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { FloatingNavigation } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';
import { afxLogos, navigationItems } from '../../constants';

export const DefaultLayout = () => {
  const { logout } = useAuth();

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <FloatingNavigation
            logos={afxLogos}
            pattern={`${import.meta.env.VITE_S3_URL}/img/x-graphic.svg`}
            items={navigationItems}
            onLogout={() => logout()}
          />
        </Stack>
        <Stack sx={{ flexGrow: 1, zIndex: 4, overflow: 'hidden' }}>
          <Outlet />
        </Stack>
      </Stack>
    </Stack>
  );
};
