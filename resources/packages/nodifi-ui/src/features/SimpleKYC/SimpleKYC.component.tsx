import { simpleKYCRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const SimpleKYC = (): ReactElement => {
  const router = createBrowserRouter(simpleKYCRoutes());

  return <RouterProvider router={router} />;
};
