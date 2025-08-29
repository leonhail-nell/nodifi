import { ApplicationErrorBoundary, creditPaperRoutes, feasibilityRoutes, scenariosRoutes } from '@nodifi/ui';
import { Navigate, RouteObject } from 'react-router-dom';
import { discoveryRoutes } from './discovery.routes';
import { enquiryRoutes } from './enquiry.routes';
import { paths } from './paths';

export const commercialRoutes = (): RouteObject[] => [
  {
    path: paths.applications.application.commercial.path,
    errorElement: <ApplicationErrorBoundary />,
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
    ],
  },
];
