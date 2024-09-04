import { newReferralRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const NewReferral = (): ReactElement => {
  const router = createBrowserRouter(newReferralRoutes());

  return <RouterProvider router={router} />;
};
