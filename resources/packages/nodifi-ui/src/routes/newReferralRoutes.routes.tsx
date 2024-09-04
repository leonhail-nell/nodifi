import { ErrorBoundary } from '@/components';
import { NewReferralPage } from '@/pages';
import { RouteObject } from 'react-router-dom';
import { assetFinanceExchange } from './assetFinanceExchange.routes';

export const newReferralRoutes = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: 'new-referral',
        children: [
          {
            index: true,
            element: <NewReferralPage />,
          },
        ],
      },
      ...assetFinanceExchange(),
    ],
  },
];
