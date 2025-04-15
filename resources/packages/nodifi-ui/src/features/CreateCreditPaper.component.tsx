import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';
import { CreateCreditPaper } from '../pages';
import { applicationRoutes } from '../routes';

export const CreateCreditPaperFeature = (): ReactElement => {
  const router = createBrowserRouter([
    {
      path: '/credit-paper/create',
      element: <CreateCreditPaper />,
    },
    ...applicationRoutes(),
  ]);

  return <RouterProvider router={router} />;
};
