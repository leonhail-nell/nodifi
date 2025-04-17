import { equifaxRoutes } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const Equifax = (): ReactElement => {
  const router = createBrowserRouter(equifaxRoutes());

  return <RouterProvider router={router} />;
};
