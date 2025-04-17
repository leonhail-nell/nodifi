import { assetFinanceExchangeRoutes } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const AssetFinanceExchange = (): ReactElement => {
  const router = createBrowserRouter(assetFinanceExchangeRoutes());

  return <RouterProvider router={router} />;
};
