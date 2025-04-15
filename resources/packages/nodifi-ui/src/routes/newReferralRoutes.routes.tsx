import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { NewReferral } from '../pages';
import { assetFinanceExchangeRoutes } from './assetFinanceExchange.routes';

export const newReferralRoutes = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: 'new-referral',
        children: [
          {
            index: true,
            element: <NewReferral />,
          },
        ],
      },
      ...assetFinanceExchangeRoutes(),
    ],
  },
];
