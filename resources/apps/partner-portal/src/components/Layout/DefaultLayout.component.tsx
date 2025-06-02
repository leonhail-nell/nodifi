import { paths } from '@/routes';
import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import DashboardOutlined from '@mui/icons-material/DashboardOutlined';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import { Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { MainNavigation } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

// Todo: these will come via the partner portal config endpoint in a follow up PR
export const logos = {
  small: {
    light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-mini.svg`,
  },
  large: {
    light: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-light.svg`,
    dark: `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-dark.svg`,
  },
} as const;

export const DefaultLayout = () => {
  const { logout } = useAuth();

  const navigationItems = [
    {
      route: paths.newReferral.path,
      label: 'Tick n Flick Referral',
      icon: ForwardToInboxOutlined,
    },
    {
      route: paths.dashboard.path,
      label: 'Dashboard',
      icon: DashboardOutlined,
    },
    {
      route: paths.accountSettings.path,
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

          <Stack spacing={2} sx={{ flexGrow: 1, zIndex: 4 }}>
            <Outlet />
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
