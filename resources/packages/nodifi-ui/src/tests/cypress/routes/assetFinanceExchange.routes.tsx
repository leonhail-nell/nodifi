import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { DashboardIndex } from '../pages/AssetFinanceExchange/Dashboard.page';
import { ViewReferral } from '../pages/AssetFinanceExchange/ViewReferral.page';
import { applicationRoutes } from './applicationRoutes.routes';
import { CreateCoPilotLoader } from './loaders/CreateCoPilotLoader.loader';
import { CreateReferralLoader } from './loaders/CreateReferralLoader.loader';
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
            element: <ViewReferral />,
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
