import { ErrorBoundary } from '@/components';
import { CreateReferralWizard } from '@/pages';
import { RouteObject } from 'react-router-dom';
import { referralHubsRoutes } from './referralHubs.routes';

export const assetFinanceExchange = (): RouteObject[] => [
  {
    path: 'create-referral',
    element: <CreateReferralWizard />,
    errorElement: <ErrorBoundary />,
  },
  ...referralHubsRoutes(),
];
