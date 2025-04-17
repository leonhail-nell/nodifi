import { applicationRoutes } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const ApplicationFlow = (): ReactElement => {
  const router = createBrowserRouter(applicationRoutes());

  return <RouterProvider router={router} />;
};
