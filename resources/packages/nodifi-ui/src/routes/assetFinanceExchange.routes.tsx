import { ErrorBoundary } from '@/components';
import { DashboardIndex } from '@/pages';
import {
  CreateCoPilotLoader,
  CreateReferralLoader,
  ReferralLoader,
  applicationRoutes,
  referralHubsRoutes,
} from '@/routes';
import { RouteObject } from 'react-router-dom';

export const assetFinanceExchange = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: 'dashboard',
        children: [
          {
            index: true,
            element: <DashboardIndex />,
          },
          {
            path: 'referrals/:referralId',
            element: <ReferralLoader />,
          },
        ],
      },
      {
        path: 'create-referral',
        element: <CreateReferralLoader />,
      },
      {
        path: 'create-copilot',
        element: <CreateCoPilotLoader />,
      },
      ...applicationRoutes(),
      ...referralHubsRoutes(),
    ],
  },
];
