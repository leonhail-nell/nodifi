import { CommercialLendingIndex as CommercialLendingIndexPage } from '@nodifi/ui';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const CommercialLendingIndex = (): ReactElement => {
  const router = createBrowserRouter([
    {
      path: '/credit-paper',
      element: <CommercialLendingIndexPage />,
    },
  ]);

  return <RouterProvider router={router} />;
};
