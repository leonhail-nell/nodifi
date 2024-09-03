import { quotesRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const Quotes = (): ReactElement => {
  const router = createBrowserRouter(quotesRoutes());

  return <RouterProvider router={router} />;
};
