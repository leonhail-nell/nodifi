import { systemManagementRoutes } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const SystemManagementTools = (): ReactElement => {
  const router = createBrowserRouter(systemManagementRoutes());

  return <RouterProvider router={router} />;
};
