import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { applicationRoutes } from '../routes';

export const ApplicationFlow = (): ReactElement => {
  const router = createBrowserRouter(applicationRoutes());

  return <RouterProvider router={router} />;
};
