import {
  EnablementApplication,
  EnablementEntities,
  EnablementLayout,
  EnablementLoanCalculator,
  EnablementLoanDetails,
  EnablementQuotes,
  EnablementSecurities,
  EnablementServicing,
} from '@/pages';
import { Navigate, RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '..';

export const enablementRoutes = (): RouteObject[] => [
  {
    path: `v2/enablement/:application`,
    element: <EnablementLayout />,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        element: <Navigate to={'./loan-details'} />,
      },
      {
        path: 'loan-details',
        element: <EnablementLoanDetails />,
      },
      {
        path: 'securities',
        element: <EnablementSecurities />,
      },
      {
        path: 'servicing',
        element: <EnablementServicing />,
      },
      {
        path: 'quotes',
        element: <EnablementQuotes />,
      },
      {
        path: 'application',
        element: <EnablementApplication />,
      },
      {
        path: 'loan-calculator',
        element: <EnablementLoanCalculator />,
      },
      {
        path: 'entities',
        element: <EnablementEntities />,
      },
    ],
  },
];
