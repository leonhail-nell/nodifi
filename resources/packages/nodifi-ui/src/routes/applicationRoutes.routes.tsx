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
import { Navigate, RouteObject } from 'react-router-dom';

export const applicationRoutes = (): RouteObject[] => [
  {
    path: `v2/applications/:application`,
    element: <NavigationProvider />,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        element: <Navigate to={'./enquiry'} />,
      },
      ...enquiryRoutes(),
      ...discoveryRoutes(),
      ...feasibilityRoutes(),
      ...scenariosRoutes(),
      ...creditPaperRoutes(),
      ...consumerApplicationRoutes(),
    ],
  },
];
