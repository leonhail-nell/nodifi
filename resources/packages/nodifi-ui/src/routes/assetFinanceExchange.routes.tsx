import { ErrorBoundary } from '@/components';
import { CreateReferralWizard, DashboardIndex, PrivacyPolicy, TermsOfUse } from '@/pages';
import { RouteObject } from 'react-router-dom';
import { referralHubsRoutes } from './referralHubs.routes';

export const assetFinanceExchange = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: 'dashboard',
        element: <DashboardIndex />,
      },
      {
        path: 'create-referral',
        element: <CreateReferralWizard />,
      },
      {
        path: 'terms-of-use',
        element: <TermsOfUse />,
      },
      {
        path: 'privacy-policy',
        element: <PrivacyPolicy />,
      },
      ...referralHubsRoutes(),
    ],
  },
];
