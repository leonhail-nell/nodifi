import { quotesRoutes } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const Quotes = (): ReactElement => {
  const router = createBrowserRouter(quotesRoutes());

  return <RouterProvider router={router} />;
};
