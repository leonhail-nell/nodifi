import { embeddedApplicationRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const SmsWidget = (): ReactElement => {
  const router = createBrowserRouter(embeddedApplicationRoutes());

  return <RouterProvider router={router} />;
};
