import { enablementRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const Enablement = (): ReactElement => {
  const router = createBrowserRouter(enablementRoutes());

  return <RouterProvider router={router} />;
};
