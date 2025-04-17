import { embeddedApplicationRoutes } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const SmsWidget = (): ReactElement => {
  const router = createBrowserRouter(embeddedApplicationRoutes());

  return <RouterProvider router={router} />;
};
