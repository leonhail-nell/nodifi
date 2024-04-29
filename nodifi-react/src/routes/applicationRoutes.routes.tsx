import { ErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers/NavigationProvider';
import { creditPaperRoutes, discoveryRoutes, enquiryRoutes, feasibilityRoutes, scenariosRoutes } from '@/routes';
import { HttpClientInterface } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const applicationRoutes = (client: HttpClientInterface): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    element: <NavigationProvider />,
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
