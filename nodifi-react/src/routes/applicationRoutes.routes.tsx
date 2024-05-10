import { ErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers/NavigationProvider';
import {
  consumerApplicationRoutes,
  creditPaperRoutes,
  discoveryRoutes,
  enquiryRoutes,
  feasibilityRoutes,
  scenariosRoutes,
} from '@/routes';
import { HttpClientInterface } from '@/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject, redirect } from 'react-router-dom';

export const applicationRoutes = (client: HttpClientInterface, queryClient?: QueryClient): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    element: <NavigationProvider />,
    loader: async ({ params: { application } }) => {
      const res = await queryClient?.fetchQuery({
        queryFn: () => client.get<{ user: App.Data.UserData }, unknown>(`users/current-user`),
        queryKey: ['getUser'],
      });

      if (!res?.user.features.applicationForms) {
        throw new Response(undefined, { status: 404 });
      }

      return queryClient?.fetchQuery({
        queryFn: () => client.get(`applications/${application}`),
        queryKey: ['getApplication', application],
      });
    },
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        loader: () => redirect('./enquiry'),
      },
      ...enquiryRoutes(),
      ...discoveryRoutes(client),
      ...scenariosRoutes(),
      ...feasibilityRoutes(client),
      ...creditPaperRoutes(),
      ...consumerApplicationRoutes(),
    ],
  },
];
