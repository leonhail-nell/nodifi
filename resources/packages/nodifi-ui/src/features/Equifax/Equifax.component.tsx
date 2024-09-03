import { equifaxRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const Equifax = (): ReactElement => {
  const router = createBrowserRouter(equifaxRoutes());

  return <RouterProvider router={router} />;
};
