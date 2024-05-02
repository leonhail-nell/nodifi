import { ErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers/NavigationProvider';
import { creditPaperRoutes, discoveryRoutes, enquiryRoutes, feasibilityRoutes, scenariosRoutes } from '@/routes';
import { HttpClientInterface } from '@/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject, redirect } from 'react-router-dom';

export const applicationRoutes = (client: HttpClientInterface, queryClient?: QueryClient): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    element: <NavigationProvider />,
    loader: async ({ params: { application } }) =>
      queryClient?.fetchQuery({
        queryFn: () => client.get(`applications/${application}`),
        queryKey: ['getApplication', application],
      }),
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
    ],
  },
];
