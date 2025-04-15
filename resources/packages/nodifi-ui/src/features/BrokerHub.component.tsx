import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { brokerHubRoutes } from '../routes';

export const BrokerHub = (): ReactElement => {
  const router = createBrowserRouter(brokerHubRoutes());

  return <RouterProvider router={router} />;
};
