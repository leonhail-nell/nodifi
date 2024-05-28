import { ErrorBoundary } from '@/components';
import { AccountSettingsLayout, GroupSettingsIndex, IntegrationSettingsIndex, UserSettingsIndex } from '@/pages';
import { Navigate, RouteObject } from 'react-router-dom';

export const accountSettingsRoutes = (): RouteObject[] => {
  return [
    {
      path: 'settings',
      element: <AccountSettingsLayout />,
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: <Navigate to={'./user'} />,
        },
        {
          path: 'user',
          element: <UserSettingsIndex />,
        },
        {
          path: 'integrations',
          element: <IntegrationSettingsIndex />,
        },
        {
          path: 'group',
          element: <GroupSettingsIndex />,
        },
      ],
    },
  ];
};
