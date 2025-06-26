import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { useMemo } from 'react';
import { RouterProvider } from 'react-router-dom';
import { applicationRoutes } from './application.routes';

export const AppRouter = () => {
  const router = useMemo(() => createBrowserRouter(applicationRoutes), []);

  return <RouterProvider router={router} />;
};
