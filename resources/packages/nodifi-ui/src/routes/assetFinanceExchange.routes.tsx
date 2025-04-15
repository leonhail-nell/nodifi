import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { DashboardIndex } from '../pages';
import { applicationRoutes } from './applicationRoutes.routes';
import { CreateCoPilotLoader, CreateReferralLoader } from './loaders';
import { ReferralLoader } from './loaders/ReferralLoader.loader';
import { referralHubsRoutes } from './referralHubs.routes';

export const assetFinanceExchangeRoutes = (): RouteObject[] => [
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
