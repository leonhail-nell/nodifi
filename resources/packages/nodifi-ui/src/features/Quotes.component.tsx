import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { quotesRoutes } from '../routes';

export const Quotes = (): ReactElement => {
  const router = createBrowserRouter(quotesRoutes());

  return <RouterProvider router={router} />;
};
