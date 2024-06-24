import { ErrorBoundary } from '@/components';
import {
  ReferralHubAgreementCreate,
  ReferralHubAgreementDetails,
  ReferralHubAvailability,
  ReferralHubsMarketplace,
  ReferralHubsOwnedAgreements,
} from '@/pages';
import { Navigate, RouteObject } from 'react-router-dom';

export const referralHubsRoutes = (): RouteObject[] => [
  {
    path: `referral-hubs`,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        element: <ReferralHubsMarketplace />,
      },
      {
        path: ':id',
        children: [
          {
            index: true,
            element: <Navigate to={'./agreement'} />,
          },
          {
            path: 'agreement',
            element: <ReferralHubAgreementCreate />,
          },
        ],
      },
      {
        path: 'owned',
        children: [
          {
            index: true,
            element: <ReferralHubsOwnedAgreements />,
          },
          {
            path: ':id',
            element: <ReferralHubAgreementDetails />,
          },
        ],
      },
      {
        path: 'availability',
        children: [
          {
            index: true,
            element: <ReferralHubAvailability />,
          },
        ],
      },
    ],
  },
];
