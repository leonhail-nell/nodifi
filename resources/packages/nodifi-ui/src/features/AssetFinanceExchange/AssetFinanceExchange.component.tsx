import { assetFinanceExchange } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const AssetFinanceExchange = (): ReactElement => {
  const router = createBrowserRouter(assetFinanceExchange());

  return <RouterProvider router={router} />;
};
