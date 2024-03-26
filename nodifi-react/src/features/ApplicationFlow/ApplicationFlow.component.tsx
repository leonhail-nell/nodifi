import { useHttpClientContext } from '@/providers';
import { applicationRoutes } from '@/routes';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const ApplicationFlow = (): ReactElement => {
  const { client } = useHttpClientContext();
  const router = createBrowserRouter(applicationRoutes(client));

  return <RouterProvider router={router} />;
};
