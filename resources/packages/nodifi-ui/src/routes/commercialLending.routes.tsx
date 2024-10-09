import { ApplicationErrorBoundary } from '@/components';
import { creditPaperRoutes, discoveryRoutes, enquiryRoutes, feasibilityRoutes, scenariosRoutes } from '@/routes';
import { Navigate, RouteObject } from 'react-router-dom';

export const commercialLendingRoutes = (): RouteObject[] => {
  return [
    {
      path: 'commercial-lending',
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
