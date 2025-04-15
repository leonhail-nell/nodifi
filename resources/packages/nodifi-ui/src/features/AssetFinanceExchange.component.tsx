import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { assetFinanceExchangeRoutes } from '../routes';

export const AssetFinanceExchange = (): ReactElement => {
  const router = createBrowserRouter(assetFinanceExchangeRoutes());

  return <RouterProvider router={router} />;
};
