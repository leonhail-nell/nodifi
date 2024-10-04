import { ApplicationErrorBoundary } from '@/components';
import { creditPaperRoutes, discoveryRoutes, enquiryRoutes, feasibilityRoutes, scenariosRoutes } from '@/routes';
import { RouteObject } from 'react-router-dom';

export const commercialLendingRoutes = (): RouteObject[] => {
  return [
    {
      path: 'commercial-lending',
      errorElement: <ApplicationErrorBoundary />,
      children: [
        ...enquiryRoutes(),
        ...discoveryRoutes(),
        ...feasibilityRoutes(),
        ...scenariosRoutes(),
        ...creditPaperRoutes(),
      ],
    },
  ];
};
