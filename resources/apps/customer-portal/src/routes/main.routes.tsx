import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { convertModule } from '@/utils/convertModule';
import { ProtectedRoute } from '@nodifi/auth';
import { ApplicationErrorBoundary, AuthLayout, PageLoader } from '@nodifi/ui';
import { createBrowserRouter, Navigate, RouteObject, RouterProvider } from 'react-router-dom';
import { validateResetPasswordTokenLoader } from './loaders/validateResetPasswordTokenLoader';
import { paths } from './paths';

export const mainRoutes = (): RouteObject[] => [
  {
    path: paths.home.path,
    element: <Navigate to={paths.applications.path} />,
  },
  {
    element: <AuthLayout />,
    children: [
      {
        path: paths.login.path,
        lazy: async () => await import('@/pages/Authentication/Login.page').then(convertModule()),
      },
      {
        path: paths.forgotPassword.path,
        lazy: async () => await import('@/pages/Authentication/ForgotPassword.page').then(convertModule()),
      },
      {
        path: paths.twoFactorAuthentication.path,
        lazy: async () => await import('@/pages/Authentication/TwoFactorAuthentication.page').then(convertModule()),
      },
      {
        path: paths.twoFactorRecovery.path,
        lazy: async () => await import('@/pages/Authentication/TwoFactorRecoveryCode.page').then(convertModule()),
      },
      {
        path: paths.twoFactorSetup.path,
        lazy: async () => await import('@/pages/Authentication/TwoFactorSetup.page').then(convertModule()),
      },
      {
        loader: validateResetPasswordTokenLoader,
        path: paths.resetPassword.path,
        lazy: async () => await import('@/pages/Authentication/ResetPassword.page').then(convertModule()),
      },
      {
        loader: validateResetPasswordTokenLoader,
        path: paths.accountSetup.path,
        lazy: async () => await import('@/pages/Authentication/AccountSetup.page').then(convertModule()),
      },
    ],
  },
  {
    element: (
      <ProtectedRoute
        onLoading={<PageLoader isLoading />}
        onUnAuthenticated={<Navigate to={paths.login.href()} />}
        onAuthenticated={<DefaultLayout />}
      />
    ),
    children: [
      {
        errorElement: <ApplicationErrorBoundary />,
        children: [
          {
            path: paths.applications.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Application/ApplicationsIndex.page').then(convertModule()),
              },
              {
                path: paths.applications.application.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/Application/ApplicationHome.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.individual.path,
                    children: [
                      {
                        path: paths.applications.application.individual.people.path,
                        children: [
                          {
                            path: paths.applications.application.individual.people.person.path,
                            lazy: async () =>
                              await import('@/pages/Application/PersonDetails.page').then(convertModule()),
                          },
                          {
                            path: paths.applications.application.individual.people.create.path,
                            lazy: async () =>
                              await import('@/pages/Application/CreatePerson.page').then(convertModule()),
                          },
                        ],
                      },
                      {
                        path: paths.applications.application.individual.income.path,
                        children: [
                          {
                            path: paths.applications.application.individual.income.person.path,
                            children: [
                              {
                                index: true,
                                lazy: async () =>
                                  await import('@/pages/Application/IncomeDetails.page').then(convertModule()),
                              },
                              {
                                path: paths.applications.application.individual.income.create.path,
                                lazy: async () =>
                                  await import('@/pages/Application/AddIncome.page').then(convertModule()),
                              },
                              {
                                path: paths.applications.application.individual.income.edit.path,
                                lazy: async () =>
                                  await import('@/pages/Application/EditIncome.page').then(convertModule()),
                              },
                            ],
                          },
                        ],
                      },
                      {
                        path: paths.applications.application.individual.assetsAndLiabilities.path,
                        children: [
                          {
                            path: paths.applications.application.individual.assetsAndLiabilities.household.path,
                            children: [
                              {
                                index: true,
                                lazy: async () =>
                                  await import('@/pages/Application/AssetsAndLiabilitiesDetails.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.individual.assetsAndLiabilities.create.path,
                                lazy: async () =>
                                  await import('@/pages/Application/CreateAssetsAndLiabilities.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.individual.assetsAndLiabilities.edit.path,
                                lazy: async () =>
                                  await import('@/pages/Application/EditAssetsAndLiabilities.page').then(
                                    convertModule()
                                  ),
                              },
                            ],
                          },
                        ],
                      },
                      {
                        path: paths.applications.application.individual.expenses.path,
                        lazy: async () => await import('@/pages/Application/Expenses.page').then(convertModule()),
                      },
                      {
                        path: paths.applications.application.individual.bankStatements.path,
                        lazy: async () =>
                          await import('@/pages/Application/ViewBankStatementRequest.page').then(convertModule()),
                      },
                    ],
                  },
                ],
              },
            ],
          },
          {
            path: paths.accountSettings.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/AccountSettings.page').then(convertModule()),
              },
              {
                path: paths.accountSettings.twoFactorSetup.path,
                lazy: async () => await import('@/pages/TwoFactorSetup.page').then(convertModule()),
              },
            ],
          },
        ],
      },
    ],
  },
];

export const MainRoutesProvider = () => <RouterProvider router={createBrowserRouter(mainRoutes())} />;
