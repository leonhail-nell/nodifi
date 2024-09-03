import { nodifiToolsRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const NodifiTools = (): ReactElement => {
  const router = createBrowserRouter(nodifiToolsRoutes());

  return <RouterProvider router={router} />;
};
