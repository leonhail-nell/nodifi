import { ErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers/NavigationProvider';
import {
  ApplicationLoader,
  commercialAssetRoutes,
  consumerApplicationRoutes,
  creditPaperRoutes,
  discoveryRoutes,
  enquiryRoutes,
  feasibilityRoutes,
  scenariosRoutes,
} from '@/routes';
import { RouteObject } from 'react-router-dom';

export const applicationRoutes = (): RouteObject[] => [
  {
    path: `v2/applications/:application`,
    element: <NavigationProvider />,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        element: <ApplicationLoader />,
      },
      ...enquiryRoutes(),
      ...discoveryRoutes(),
      ...feasibilityRoutes(),
      ...scenariosRoutes(),
      ...creditPaperRoutes(),
      ...consumerApplicationRoutes(),
      ...commercialAssetRoutes(),
    ],
  },
];
