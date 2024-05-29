import {
  ReferralHubAgreementCreate,
  ReferralHubAgreementDetails,
  ReferralHubAvailability,
  ReferralHubsMarketplace,
  ReferralHubsOwned,
} from '@/pages';
import { RouteObject, redirect } from 'react-router-dom';
import { ErrorBoundary } from '..';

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
            loader: () => redirect('./agreement'), // TODO: might need a loader for auth here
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
            element: <ReferralHubsOwned />,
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
