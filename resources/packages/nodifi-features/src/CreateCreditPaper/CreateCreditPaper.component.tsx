import { applicationRoutes, CreateCreditPaper as CreateCreditPaperPage } from '@nodifi/ui';
import { ReactElement } from 'react';
import { createBrowserRouter, RouterProvider } from 'react-router-dom';

export const CreateCreditPaper = (): ReactElement => {
  const router = createBrowserRouter([
    {
      path: '/credit-paper/create',
      element: <CreateCreditPaperPage />,
    },
    ...applicationRoutes(),
  ]);

  return <RouterProvider router={router} />;
};
