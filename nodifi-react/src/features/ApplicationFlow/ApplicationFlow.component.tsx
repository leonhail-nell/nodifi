import { applicationRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const ApplicationFlow = (): ReactElement => {
  const { routes } = applicationRoutes();

  const router = createBrowserRouter(routes);

  return <RouterProvider router={router} />;
};
