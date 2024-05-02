import { useHttpClientContext } from '@/providers';
import { applicationRoutes } from '@/routes';
import { useQueryClient } from '@tanstack/react-query';
import { ReactElement } from 'react';
import { RouterProvider, createBrowserRouter } from 'react-router-dom';

export const ApplicationFlow = (): ReactElement => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  const router = createBrowserRouter(applicationRoutes(client, queryClient));

  return <RouterProvider router={router} />;
};
