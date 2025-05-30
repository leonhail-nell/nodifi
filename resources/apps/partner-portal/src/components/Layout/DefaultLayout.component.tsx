import { paths } from '@/routes';
import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import { Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { MainNavigation } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

export const DefaultLayout = () => {
  const { logout } = useAuth();

  const navigationItems = [
    {
      route: paths.accountSettings.href(),
      label: 'My Account',
      icon: AccountCircleOutlined,
    },
  ];

  return (
    <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
      <Stack direction={'row'} flexGrow={1}>
        <Stack sx={{ zIndex: 5 }}>
          <MainNavigation
            logos={{
              small: {
                light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
                dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
              },
              large: {
                light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-light.svg`,
                dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-dark.svg`,
              },
            }}
            items={navigationItems}
            onLogout={logout}
          />
        </Stack>

        <Stack spacing={2} sx={{ flexGrow: 1, pt: '3vh', zIndex: 4 }} paddingX={4}>
          <Outlet />
        </Stack>
      </Stack>
    </Stack>
  );
};
