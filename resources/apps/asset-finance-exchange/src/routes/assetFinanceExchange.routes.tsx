import { PlainLayout } from '@/components/Layout/Plain.component';
import { convertModule } from '@/utils';
import { ProtectedRoute } from '@nodifi/auth';
import {
  applicationRoutes,
  CreateReferral,
  ErrorBoundary,
  MarketplaceEditProfile,
  MarketplaceSettings,
  PageLoader,
  ReferralHubAgreementCreate,
  ReferralHubAgreementCreateErrorBoundary,
  ReferralHubAgreementDetails,
  ReferralHubAgreementExecuted,
  ReferralHubAgreementUpdate,
  ReferralHubAvailability,
  ReferralHubsMarketplace,
  ReferralHubsOwnedAgreements,
} from '@nodifi/ui';
import { createBrowserRouter, Navigate, Outlet, RouteObject, RouterProvider } from 'react-router-dom';
import { DefaultLayout } from '../components/Layout/Default.component';
import { Dashboard, ViewReferral } from '../pages';
import { CreateCoPilotLoader, CreateReferralLoader } from './loaders';
import { paths } from './paths';

export const assetFinanceExchange = (): RouteObject[] => [
  {
    element: <PlainLayout />,
    children: [
      {
        path: paths.login.path,
        lazy: async () => await import('@/pages/Authentication/Login.page').then(convertModule()),
      },
    ],
  },
  {
    element: <DefaultLayout />,
    children: [
      {
        errorElement: <ErrorBoundary />,
        element: (
          <ProtectedRoute
            onLoading={<PageLoader isLoading />}
            onUnAuthenticated={<Navigate to={paths.login.href()} />}
            onAuthenticated={<Outlet />}
          />
        ),
        children: [
          {
            path: '/',
            children: [
              {
                index: true,
                element: <Navigate to={'./marketplace'} />,
              },
              {
                path: 'referrals/:referralId',
                element: <ViewReferral />,
              },
            ],
          },
          {
            path: 'dashboard',
            children: [
              {
                index: true,
                element: <Dashboard />,
              },
              {
                path: 'referrals/:referralId',
                element: <ViewReferral />,
              },
            ],
          },
          {
            path: 'new-referral',
            element: <CreateReferralLoader />,
          },
          {
            path: 'create-copilot',
            element: <CreateCoPilotLoader />,
          },
          {
            path: `marketplace`,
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
          ...applicationRoutes(),
        ],
      },
    ],
  },
];

export const AssetFinanceExchangeBrowserRoutes = () => (
  <RouterProvider router={createBrowserRouter(assetFinanceExchange())} />
);
