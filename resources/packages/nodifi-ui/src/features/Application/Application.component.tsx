import { applicationRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const Application = (): ReactElement => {
  const router = createBrowserRouter(applicationRoutes());

  return <RouterProvider router={router} />;
};
