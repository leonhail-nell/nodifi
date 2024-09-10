import { ErrorBoundary } from '@/components';
import {
  AmortisationCalculator,
  ApplicationDetails,
  ApplicationLayout,
  Documents,
  Entities,
  LoanDetails,
  Quotes,
  Securities,
  Servicing,
} from '@/pages';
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
      {
        element: <ApplicationLayout />,
        children: [
          {
            path: 'loan-details',
            element: <LoanDetails />,
          },
          {
            path: 'securities',
            element: <Securities />,
          },
          {
            path: 'servicing',
            element: <Servicing />,
          },
          {
            path: 'application',
            element: <ApplicationDetails />,
          },
          {
            path: 'documents',
            element: <Documents />,
          },
          {
            path: 'quotes',
            element: <Quotes />,
          },
          {
            path: 'loan-calculator',
            element: <AmortisationCalculator />,
          },
          {
            path: 'entities',
            element: <Entities />,
          },
        ],
      },
    ],
  },
];
