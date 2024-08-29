import { ErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers/NavigationProvider';
import {
  ApplicationLoader,
  commercialAssetRoutes,
  consumerApplicationRoutes,
  creditPaperRoutes,
  discoveryRoutes,
  enablementRoutes,
  enquiryRoutes,
  feasibilityRoutes,
  scenariosRoutes,
} from '@/routes';
import { RouteObject } from 'react-router-dom';

export const applicationRoutes = (): RouteObject[] => [
  {
    path: `v2/applications/:application`,
    errorElement: <ErrorBoundary />,
    children: [
      {
        element: <NavigationProvider />,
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
      ...enablementRoutes(),
    ],
  },
];
