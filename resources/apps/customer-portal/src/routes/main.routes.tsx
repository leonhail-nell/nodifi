import { ApplicationProtectedRoute } from '@/components/common/ApplicationProtectedRoute.component';
import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { ErrorLayout } from '@/components/Layout/ErrorLayout.component';
import { convertModule } from '@/utils/convertModule';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  ApplicationErrorBoundary,
  AuthLayout,
  HandleViteModuleError,
  PageLoader,
  RoleTreeViewModeProvider,
} from '@nodifi/ui';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, Navigate, redirect, RouteObject, RouterProvider } from 'react-router-dom';
import { applicationLoader } from './loaders/applicationLoader';
import { businessApplicationLoader } from './loaders/businessApplicationLoader';
import { guarantorLoader } from './loaders/guarantorLoader';
import { validateResetPasswordTokenLoader } from './loaders/validateResetPasswordTokenLoader';

const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    errorElement: <ErrorLayout />,
    element: <HandleViteModuleError />,
    children: [
      {
        path: paths.home.path,
        loader: () => redirect(paths.applications.href()),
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
                    lazy: async () =>
                      await import('@/pages/Applications/Application/ApplicationsIndex.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.path,
                    element: <ApplicationProtectedRoute />,
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application } }) =>
                          await applicationLoader({ queryClient, application: application }),
                      },
                      {
                        path: paths.applications.application.individual.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Applications/Application/IndividualApplicationHome.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.individual.people.path,
                            children: [
                              {
                                path: paths.applications.application.individual.people.person.path,
                                lazy: async () =>
                                  await import('@/pages/Applications/Application/PersonDetails.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.individual.people.create.path,
                                lazy: async () =>
                                  await import('@/pages/Applications/Application/CreatePerson.page').then(
                                    convertModule()
                                  ),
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
                                      await import('@/pages/Applications/Application/IncomeDetails.page').then(
                                        convertModule()
                                      ),
                                  },
                                  {
                                    path: paths.applications.application.individual.income.create.path,
                                    lazy: async () =>
                                      await import('@/pages/Applications/Application/AddIncome.page').then(
                                        convertModule()
                                      ),
                                  },
                                  {
                                    path: paths.applications.application.individual.income.edit.path,
                                    lazy: async () =>
                                      await import('@/pages/Applications/Application/EditIncome.page').then(
                                        convertModule()
                                      ),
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
                                      await import(
                                        '@/pages/Applications/Application/AssetsAndLiabilitiesDetails.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.individual.assetsAndLiabilities.create.path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/CreateAssetsAndLiabilities.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.individual.assetsAndLiabilities.edit.path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/EditAssetsAndLiabilities.page'
                                      ).then(convertModule()),
                                  },
                                ],
                              },
                            ],
                          },
                          {
                            path: paths.applications.application.individual.expenses.path,
                            lazy: async () =>
                              await import('@/pages/Applications/Application/Expenses.page').then(convertModule()),
                          },
                          {
                            path: paths.applications.application.individual.bankStatements.path,
                            children: [
                              {
                                path: paths.applications.application.individual.bankStatements.hash.path,
                                lazy: async () =>
                                  await import('@/pages/Applications/Application/ViewBankStatementRequest.page').then(
                                    convertModule()
                                  ),
                              },
                            ],
                          },
                          {
                            path: paths.applications.application.individual.documentCollection.path,
                            lazy: async () =>
                              await import('@/pages/Applications/Application/ViewDocumentCollectionRequest.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.individual.guarantor.path,
                            children: [
                              {
                                index: true,
                                loader: async ({ params: { application, structure } }: LoaderFunctionArgs) =>
                                  await guarantorLoader({ queryClient, application, structure }),
                              },
                              {
                                path: paths.applications.application.individual.guarantor.roleTree.path,
                                element: <RoleTreeViewModeProvider />,
                                children: [
                                  {
                                    path: paths.applications.application.individual.guarantor.roleTree.structure.path,
                                    children: [
                                      {
                                        index: true,
                                        lazy: async () =>
                                          await import(
                                            '@/pages/Applications/Application/Guarantor/GuarantorRoleTreeIndex.page'
                                          ).then(convertModule()),
                                      },
                                      {
                                        path: paths.applications.application.individual.guarantor.roleTree.structure
                                          .node.path,
                                        children: [
                                          {
                                            index: true,
                                            loader: async ({
                                              params: { application, structure, node },
                                            }: LoaderFunctionArgs) => {
                                              if (!application || !structure || !node) {
                                                throw new Response('Missing parameters', { status: 400 });
                                              }

                                              redirect(
                                                paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                                                  application,
                                                  structure,
                                                  node
                                                )
                                              );
                                            },
                                          },
                                          {
                                            path: paths.applications.application.individual.guarantor.roleTree.structure
                                              .node.details.path,
                                            children: [
                                              {
                                                index: true,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/Business/NodeIndex.page'
                                                  ).then(convertModule()),
                                              },
                                              {
                                                path: paths.applications.application.individual.guarantor.roleTree
                                                  .structure.node.details.business.path,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/Business/NodeBusinessDetails.page'
                                                  ).then(convertModule()),
                                              },
                                              {
                                                path: paths.applications.application.individual.guarantor.roleTree
                                                  .structure.node.details.person.path,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/Business/NodePersonDetails.page'
                                                  ).then(convertModule()),
                                              },
                                            ],
                                          },
                                          {
                                            path: paths.applications.application.individual.guarantor.roleTree.structure
                                              .node.income.path,
                                            children: [
                                              {
                                                path: paths.applications.application.individual.guarantor.roleTree
                                                  .structure.node.income.business.path,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/Business/NodeBusinessIncome.page'
                                                  ).then(convertModule()),
                                              },
                                              {
                                                path: paths.applications.application.individual.guarantor.roleTree
                                                  .structure.node.income.person.path,
                                                children: [
                                                  {
                                                    index: true,
                                                    lazy: async () =>
                                                      await import(
                                                        '@/pages/Applications/Application/IncomeDetails.page'
                                                      ).then(convertModule()),
                                                  },
                                                  {
                                                    path: paths.applications.application.individual.guarantor.roleTree
                                                      .structure.node.income.person.create.path,
                                                    lazy: async () =>
                                                      await import(
                                                        '@/pages/Applications/Application/AddIncome.page'
                                                      ).then(convertModule()),
                                                  },
                                                  {
                                                    path: paths.applications.application.individual.guarantor.roleTree
                                                      .structure.node.income.person.edit.path,
                                                    lazy: async () =>
                                                      await import(
                                                        '@/pages/Applications/Application/EditIncome.page'
                                                      ).then(convertModule()),
                                                  },
                                                ],
                                              },
                                            ],
                                          },
                                          {
                                            path: paths.applications.application.individual.guarantor.roleTree.structure
                                              .node.expenses.path,
                                            children: [
                                              {
                                                index: true,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/Business/NodePersonExpenses.page'
                                                  ).then(convertModule()),
                                              },
                                            ],
                                          },
                                          {
                                            path: paths.applications.application.individual.guarantor.roleTree.structure
                                              .node.assetsAndLiabilities.path,
                                            children: [
                                              {
                                                index: true,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/Business/NodeAssetsAndLiabilities.page'
                                                  ).then(convertModule()),
                                              },
                                              {
                                                path: paths.applications.application.individual.guarantor.roleTree
                                                  .structure.node.assetsAndLiabilities.entity.path,
                                                children: [
                                                  {
                                                    path: paths.applications.application.individual.guarantor.roleTree
                                                      .structure.node.assetsAndLiabilities.entity.create.path,
                                                    lazy: async () =>
                                                      await import(
                                                        '@/pages/Applications/Application/CreateAssetsAndLiabilities.page'
                                                      ).then(convertModule()),
                                                  },
                                                  {
                                                    path: paths.applications.application.individual.guarantor.roleTree
                                                      .structure.node.assetsAndLiabilities.entity.asset.path,
                                                    children: [
                                                      {
                                                        path: paths.applications.application.individual.guarantor
                                                          .roleTree.structure.node.assetsAndLiabilities.entity.asset
                                                          .kind.path,
                                                        children: [
                                                          {
                                                            path: paths.applications.application.business.entities
                                                              .structure.node.assetsAndLiabilities.entity.asset.kind
                                                              .edit.path,
                                                            lazy: async () =>
                                                              await import(
                                                                '@/pages/Applications/Application/EditAssetsAndLiabilities.page'
                                                              ).then(convertModule()),
                                                          },
                                                        ],
                                                      },
                                                    ],
                                                  },
                                                ],
                                              },
                                            ],
                                          },
                                          {
                                            path: paths.applications.application.individual.guarantor.roleTree.structure
                                              .node.businessCreate.path,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/AddBusinessNode.page'
                                              ).then(convertModule()),
                                          },
                                          {
                                            path: paths.applications.application.individual.guarantor.roleTree.structure
                                              .node.personCreate.path,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/AddPersonNode.page'
                                              ).then(convertModule()),
                                          },
                                        ],
                                      },
                                    ],
                                  },
                                ],
                              },
                              {
                                path: paths.applications.application.individual.guarantor.create.path,
                                children: [
                                  {
                                    index: true,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Business/SelectSpvEntityType.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.individual.guarantor.create.business.path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Guarantor/AddBusinessGuarantor.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.individual.guarantor.create.individual.path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Guarantor/AddIndividualGuarantor.page'
                                      ).then(convertModule()),
                                  },
                                ],
                              },
                              {
                                path: paths.applications.application.individual.guarantor.noGuarantor.path,
                                lazy: async () =>
                                  await import('@/pages/Applications/Application/Guarantor/NoGuarantor.page').then(
                                    convertModule()
                                  ),
                              },
                            ],
                          },
                        ],
                      },
                      {
                        path: paths.applications.application.business.path,
                        element: <RoleTreeViewModeProvider />,
                        children: [
                          {
                            index: true,
                            loader: async ({ params: { application } }) =>
                              await businessApplicationLoader({ queryClient, application: application }),
                          },
                          {
                            path: paths.applications.application.business.entities.path,
                            children: [
                              {
                                path: paths.applications.application.business.entities.structure.path,
                                children: [
                                  {
                                    index: true,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Business/BusinessApplicationHome.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.business.entities.structure.node.path,
                                    children: [
                                      {
                                        index: true,
                                        loader: async ({
                                          params: { application, structure, node },
                                        }: LoaderFunctionArgs) => {
                                          if (!application || !structure || !node) {
                                            throw new Response('Missing parameters', { status: 400 });
                                          }

                                          redirect(
                                            paths.applications.application.business.entities.structure.node.details.href(
                                              application,
                                              structure,
                                              node
                                            )
                                          );
                                        },
                                      },
                                      {
                                        path: paths.applications.application.business.entities.structure.node.details
                                          .path,
                                        children: [
                                          {
                                            index: true,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/NodeIndex.page'
                                              ).then(convertModule()),
                                          },
                                          {
                                            path: paths.applications.application.business.entities.structure.node
                                              .details.business.path,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/NodeBusinessDetails.page'
                                              ).then(convertModule()),
                                          },
                                          {
                                            path: paths.applications.application.business.entities.structure.node
                                              .details.person.path,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/NodePersonDetails.page'
                                              ).then(convertModule()),
                                          },
                                        ],
                                      },
                                      {
                                        path: paths.applications.application.business.entities.structure.node.income
                                          .path,
                                        children: [
                                          {
                                            path: paths.applications.application.business.entities.structure.node.income
                                              .business.path,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/NodeBusinessIncome.page'
                                              ).then(convertModule()),
                                          },
                                          {
                                            path: paths.applications.application.business.entities.structure.node.income
                                              .person.path,
                                            children: [
                                              {
                                                index: true,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/IncomeDetails.page'
                                                  ).then(convertModule()),
                                              },
                                              {
                                                path: paths.applications.application.business.entities.structure.node
                                                  .income.person.create.path,
                                                lazy: async () =>
                                                  await import('@/pages/Applications/Application/AddIncome.page').then(
                                                    convertModule()
                                                  ),
                                              },
                                              {
                                                path: paths.applications.application.business.entities.structure.node
                                                  .income.person.edit.path,
                                                lazy: async () =>
                                                  await import('@/pages/Applications/Application/EditIncome.page').then(
                                                    convertModule()
                                                  ),
                                              },
                                            ],
                                          },
                                        ],
                                      },
                                      {
                                        path: paths.applications.application.business.entities.structure.node.expenses
                                          .path,
                                        children: [
                                          {
                                            index: true,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/NodePersonExpenses.page'
                                              ).then(convertModule()),
                                          },
                                        ],
                                      },
                                      {
                                        path: paths.applications.application.business.entities.structure.node
                                          .assetsAndLiabilities.path,
                                        children: [
                                          {
                                            index: true,
                                            lazy: async () =>
                                              await import(
                                                '@/pages/Applications/Application/Business/NodeAssetsAndLiabilities.page'
                                              ).then(convertModule()),
                                          },
                                          {
                                            path: paths.applications.application.business.entities.structure.node
                                              .assetsAndLiabilities.entity.path,
                                            children: [
                                              {
                                                path: paths.applications.application.business.entities.structure.node
                                                  .assetsAndLiabilities.entity.create.path,
                                                lazy: async () =>
                                                  await import(
                                                    '@/pages/Applications/Application/CreateAssetsAndLiabilities.page'
                                                  ).then(convertModule()),
                                              },
                                              {
                                                path: paths.applications.application.business.entities.structure.node
                                                  .assetsAndLiabilities.entity.asset.path,
                                                children: [
                                                  {
                                                    path: paths.applications.application.business.entities.structure
                                                      .node.assetsAndLiabilities.entity.asset.kind.path,
                                                    children: [
                                                      {
                                                        path: paths.applications.application.business.entities.structure
                                                          .node.assetsAndLiabilities.entity.asset.kind.edit.path,
                                                        lazy: async () =>
                                                          await import(
                                                            '@/pages/Applications/Application/EditAssetsAndLiabilities.page'
                                                          ).then(convertModule()),
                                                      },
                                                    ],
                                                  },
                                                ],
                                              },
                                            ],
                                          },
                                        ],
                                      },
                                      {
                                        path: paths.applications.application.business.entities.structure.node
                                          .businessCreate.path,
                                        lazy: async () =>
                                          await import(
                                            '@/pages/Applications/Application/Business/AddBusinessNode.page'
                                          ).then(convertModule()),
                                      },
                                      {
                                        path: paths.applications.application.business.entities.structure.node
                                          .personCreate.path,
                                        lazy: async () =>
                                          await import(
                                            '@/pages/Applications/Application/Business/AddPersonNode.page'
                                          ).then(convertModule()),
                                      },
                                    ],
                                  },
                                  {
                                    path: paths.applications.application.business.entities.structure.bankStatements
                                      .path,
                                    children: [
                                      {
                                        path: paths.applications.application.business.entities.structure.bankStatements
                                          .hash.path,
                                        lazy: async () =>
                                          await import(
                                            '@/pages/Applications/Application/ViewBankStatementRequest.page'
                                          ).then(convertModule()),
                                      },
                                    ],
                                  },
                                  {
                                    path: paths.applications.application.business.entities.structure.documentCollection
                                      .path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/ViewDocumentCollectionRequest.page'
                                      ).then(convertModule()),
                                  },
                                ],
                              },
                              {
                                path: paths.applications.application.business.entities.create.path,
                                children: [
                                  {
                                    index: true,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Business/SelectSpvEntityType.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.business.entities.create.business.path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Business/AddBusinessSpv.page'
                                      ).then(convertModule()),
                                  },
                                  {
                                    path: paths.applications.application.business.entities.create.individual.path,
                                    lazy: async () =>
                                      await import(
                                        '@/pages/Applications/Application/Business/AddIndividualSpv.page'
                                      ).then(convertModule()),
                                  },
                                ],
                              },
                            ],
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
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
