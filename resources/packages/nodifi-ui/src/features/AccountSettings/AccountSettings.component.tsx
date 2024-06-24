import { accountSettingsRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const AccountSettingsFeature = (): ReactElement => {
  const router = createBrowserRouter(accountSettingsRoutes());

  return <RouterProvider router={router} />;
};
