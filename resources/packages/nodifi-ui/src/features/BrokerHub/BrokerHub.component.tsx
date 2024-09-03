import { brokerHubRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const BrokerHub = (): ReactElement => {
  const router = createBrowserRouter(brokerHubRoutes());

  return <RouterProvider router={router} />;
};
