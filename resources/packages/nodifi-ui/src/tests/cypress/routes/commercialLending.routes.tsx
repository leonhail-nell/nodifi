import { Navigate, RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary } from '../../../components';
import { creditPaperRoutes } from './creditPaper.routes';
import { discoveryRoutes } from './discovery.routes';
import { enquiryRoutes } from './enquiryRoutes.routes';
import { feasibilityRoutes } from './feasibility.routes';
import { scenariosRoutes } from './scenarios.routes';

export const commercialLendingRoutes = (): RouteObject[] => {
  return [
    {
      path: 'commercial',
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
};
