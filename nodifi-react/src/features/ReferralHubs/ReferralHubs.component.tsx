import { referralHubsRoutes } from '@/routes/referralHubs.routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const ReferralHubs = (): ReactElement => {
  const router = createBrowserRouter(referralHubsRoutes());

  return <RouterProvider router={router} />;
};
