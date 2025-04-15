import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { systemManagementRoutes } from '../routes';

export const SystemManagementTools = (): ReactElement => {
  const router = createBrowserRouter(systemManagementRoutes());

  return <RouterProvider router={router} />;
};
