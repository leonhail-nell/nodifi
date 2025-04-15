import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { newReferralRoutes } from '../routes';

export const NewReferral = (): ReactElement => {
  const router = createBrowserRouter(newReferralRoutes());

  return <RouterProvider router={router} />;
};
