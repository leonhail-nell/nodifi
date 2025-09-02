import { ApplicationErrorBoundary } from '@nodifi/ui';
import { Navigate, RouteObject } from 'react-router-dom';
import { creditPapersRoutes } from './creditPapers.routes';
import { discoveryRoutes } from './discovery.routes';
import { enquiryRoutes } from './enquiry.routes';
import { feasibilityRoutes } from './feasibility.routes';
import { paths } from './paths';
import { scenariosRoutes } from './scenarios.routes';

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
      ...creditPapersRoutes(),
    ],
  },
];
