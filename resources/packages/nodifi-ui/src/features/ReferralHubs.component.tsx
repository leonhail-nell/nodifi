import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { referralHubsRoutes } from '../routes';

export const ReferralHubs = (): ReactElement => {
  const router = createBrowserRouter(referralHubsRoutes());

  return <RouterProvider router={router} />;
};
