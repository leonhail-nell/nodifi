import { CommercialLendingIndex } from '@/pages';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const CommercialLendingIndexFeature = (): ReactElement => {
  const router = createBrowserRouter([
    {
      path: '/credit-paper',
      element: <CommercialLendingIndex />,
    },
  ]);

  return <RouterProvider router={router} />;
};
