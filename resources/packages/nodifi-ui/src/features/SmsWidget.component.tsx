import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { embeddedApplicationRoutes } from '../routes';

export const SmsWidget = (): ReactElement => {
  const router = createBrowserRouter(embeddedApplicationRoutes());

  return <RouterProvider router={router} />;
};
