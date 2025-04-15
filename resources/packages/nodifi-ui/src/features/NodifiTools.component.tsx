import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { nodifiToolsRoutes } from '../routes';

export const NodifiTools = (): ReactElement => {
  const router = createBrowserRouter(nodifiToolsRoutes());

  return <RouterProvider router={router} />;
};
