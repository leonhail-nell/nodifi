import { Navigate, RouteObject } from 'react-router-dom';
import { ErrorBoundary, ReferralHubAgreementCreateErrorBoundary } from '../components';
import {
  CreateReferral,
  MarketplaceEditProfile,
  MarketplaceSettings,
  ReferralHubAgreementCreate,
  ReferralHubAgreementDetails,
  ReferralHubAgreementExecuted,
  ReferralHubAgreementUpdate,
  ReferralHubAvailability,
  ReferralHubsMarketplace,
  ReferralHubsOwnedAgreements,
} from '../pages';
import { ReferralLoader } from './loaders/ReferralLoader.loader';

export const referralHubsRoutes = (): RouteObject[] => [
  {
    path: `marketplace`,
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
            errorElement: <ReferralHubAgreementCreateErrorBoundary />,
          },
          {
            path: 'executed',
            element: <ReferralHubAgreementExecuted />,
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
          {
            path: ':id/agreement-update',
            element: <ReferralHubAgreementUpdate />,
          },
          {
            path: 'settings',
            element: <MarketplaceSettings />,
          },
          {
            path: 'profile',
            element: <MarketplaceEditProfile />,
          },
          {
            path: `create-referral`,
            element: <CreateReferral />,
          },
          {
            path: 'referrals/:referralId',
            element: <ReferralLoader />,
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
    ],
  },
];
