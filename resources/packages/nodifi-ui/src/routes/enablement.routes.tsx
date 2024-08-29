import {
  EnablementApplication,
  EnablementDocuments,
  EnablementEntities,
  EnablementLayout,
  EnablementLoanCalculator,
  EnablementLoanDetails,
  EnablementQuotes,
  EnablementSecurities,
  EnablementServicing,
} from '@/pages';
import { Navigate, RouteObject } from 'react-router-dom';

export const enablementRoutes = (): RouteObject[] => [
  {
    element: <EnablementLayout />,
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
        path: 'application',
        element: <EnablementApplication />,
      },
      {
        path: 'documents',
        element: <EnablementDocuments />,
      },
      {
        path: 'quotes',
        element: <EnablementQuotes />,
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
