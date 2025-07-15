import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { useMemo } from 'react';
import { RouterProvider } from 'react-router-dom';
import { mainRoutes } from './main.routes';

export const AppRouter = () => {
  const router = useMemo(() => createBrowserRouter(mainRoutes), []);

  return <RouterProvider router={router} />;
};
