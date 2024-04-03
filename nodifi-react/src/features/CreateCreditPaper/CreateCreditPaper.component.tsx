import { CreateCreditPaper } from '@/pages';
import { useHttpClientContext } from '@/providers';
import { applicationRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const CreateCreditPaperFeature = (): ReactElement => {
  const { client } = useHttpClientContext();
  const router = createBrowserRouter([
    {
      path: '/credit-paper/create',
      element: <CreateCreditPaper />,
    },
    ...applicationRoutes(client),
  ]);

  return <RouterProvider router={router} />;
};
