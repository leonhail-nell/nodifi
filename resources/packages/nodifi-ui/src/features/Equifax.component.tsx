import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { equifaxRoutes } from '../routes';

export const Equifax = (): ReactElement => {
  const router = createBrowserRouter(equifaxRoutes());

  return <RouterProvider router={router} />;
};
