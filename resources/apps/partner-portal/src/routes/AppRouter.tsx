import { useMemo } from 'react';
import { createBrowserRouter, RouterProvider } from 'react-router-dom';
import { applicationRoutes } from './application.routes';

export const AppRouter = () => {
  const router = useMemo(() => createBrowserRouter(applicationRoutes), []);

  return <RouterProvider router={router} />;
};
