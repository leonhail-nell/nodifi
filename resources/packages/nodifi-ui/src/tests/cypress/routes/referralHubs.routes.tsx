import { Navigate, RouteObject } from 'react-router-dom';
import { ErrorBoundary, ReferralHubAgreementCreateErrorBoundary } from '../../../components';
import { CreateReferral } from '../pages/AssetFinanceExchange/CreateReferral.page';
import { MarketplaceEditProfile } from '../pages/AssetFinanceExchange/MarketplaceEditProfile.page';
import { MarketplaceSettings } from '../pages/AssetFinanceExchange/MarketplaceSettings.page';
import { ViewReferral } from '../pages/AssetFinanceExchange/ViewReferral.page';
import { ReferralHubAgreementCreate } from '../pages/ReferralHubs/ReferralHubAgreementCreate.page';
import { ReferralHubAgreementDetails } from '../pages/ReferralHubs/ReferralHubAgreementDetails.page';
import { ReferralHubAgreementExecuted } from '../pages/ReferralHubs/ReferralHubAgreementExecuted.page';
import { ReferralHubAgreementUpdate } from '../pages/ReferralHubs/ReferralHubAgreementUpdate.page';
import { ReferralHubAvailability } from '../pages/ReferralHubs/ReferralHubAvailability.page';
import { ReferralHubsMarketplace } from '../pages/ReferralHubs/ReferralHubsMarketplace.page';
import { ReferralHubsOwnedAgreements } from '../pages/ReferralHubs/ReferralHubsOwnedAgreements.page';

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
            element: <ViewReferral />,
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
