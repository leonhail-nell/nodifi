import { crmLoader } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ReferralHubAgreementCreateErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { Navigate, RouteObject } from 'react-router';

export const marketplaceRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    id: paths.marketplace.path,
    path: paths.marketplace.path,
    loader: async () => await crmLoader({ queryClient }),
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/Marketplace/Marketplace.page').then(convertModule()),
      },
      {
        path: paths.marketplace.referralHub.path,
        children: [
          {
            index: true,
            element: <Navigate to={'./agreement'} />,
          },
          {
            path: paths.marketplace.referralHub.agreement.path,
            errorElement: <ReferralHubAgreementCreateErrorBoundary />,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/ReferralHub/ReferralHubAgreementCreate.page').then(
                convertModule()
              ),
          },
          {
            path: paths.marketplace.referralHub.executed.path,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/ReferralHub/ReferralHubAgreementExecuted.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.marketplace.owned.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/Owned/ReferralHubsOwnedAgreements.page').then(convertModule()),
          },
          {
            path: paths.marketplace.owned.agreement.path,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/Owned/ReferralHubAgreementDetails.page').then(convertModule()),
          },
          {
            path: paths.marketplace.owned.agreementUpdate.path,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/Owned/ReferralHubAgreementUpdate.page').then(convertModule()),
          },
          {
            path: paths.marketplace.owned.settings.path,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/Owned/MarketplaceSettings.page').then(convertModule()),
          },
          {
            path: paths.marketplace.owned.editProfile.path,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/Owned/MarketplaceEditProfile.page').then(convertModule()),
          },
          {
            path: paths.marketplace.owned.createReferral.path,
            lazy: async () => await import('@nodifi/pages/Marketplace/Owned/CreateReferral.page').then(convertModule()),
          },
          {
            path: paths.marketplace.owned.referrals.path,
            children: [
              {
                path: paths.marketplace.owned.referrals.referral.path,
                lazy: async () =>
                  await import('@nodifi/pages/Marketplace/Owned/ViewReferral.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.marketplace.owned.availability.path,
            lazy: async () =>
              await import('@nodifi/pages/Marketplace/Owned/ReferralHubAvailability.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
