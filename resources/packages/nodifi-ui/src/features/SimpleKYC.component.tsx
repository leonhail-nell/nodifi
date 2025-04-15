import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { simpleKYCRoutes } from '../routes';

export const SimpleKYC = (): ReactElement => {
  const router = createBrowserRouter(simpleKYCRoutes());

  return <RouterProvider router={router} />;
};
