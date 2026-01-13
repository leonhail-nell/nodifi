import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { ApplicationErrorBoundary, ErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';
import { businessIncomeLoader } from './loaders/businessIncomeLoader';
import { entityStructureLoader } from './loaders/entityStructureLoader';
import { roleTreeEditDetailsLoader } from './loaders/roleTreeEditDetailsLoader';

export const businessRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.applications.application.business.path,
    errorElement: <ApplicationErrorBoundary />,
    children: [
      {
        index: true,
        loader: async ({ params: { application } }: LoaderFunctionArgs) =>
          redirect(paths.applications.application.business.entityStructure.addPrimaryBorrower.href(application)),
      },
      {
        path: paths.applications.application.business.entityStructure.path,
        errorElement: <ErrorBoundary />,
        children: [
          {
            index: true,
            loader: async ({ params: { application, structure } }: LoaderFunctionArgs) =>
              await entityStructureLoader({ queryClient, application, structure }),
          },
          {
            path: paths.applications.application.business.entityStructure.roleTree.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Business/EntityStructure/EntityStructureRoleTreeLayout.page').then(
                convertModule()
              ),
            children: [
              {
                path: paths.applications.application.business.entityStructure.roleTree.structure.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeIndex.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.business.entityStructure.roleTree.structure.node.path,
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                          redirect(
                            paths.applications.application.business.entityStructure.roleTree.structure.node.details.href(
                              application,
                              structure,
                              node
                            )
                          ),
                      },
                      {
                        path: paths.applications.application.business.entityStructure.roleTree.structure.node.details
                          .path,
                        children: [
                          {
                            index: true,
                            loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                              await roleTreeEditDetailsLoader({ queryClient, application, structure, node }),
                          },
                          {
                            path: paths.applications.application.business.entityStructure.roleTree.structure.node
                              .details.person.path,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditPersonDetails.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.business.entityStructure.roleTree.structure.node
                              .details.business.path,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditBusinessDetails.page').then(
                                convertModule()
                              ),
                          },
                        ],
                      },
                      {
                        path: paths.applications.application.business.entityStructure.roleTree.structure.node
                          .personCreate.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeAddPerson.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.business.entityStructure.roleTree.structure.node
                          .businessCreate.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeAddBusiness.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.business.entityStructure.roleTree.structure.node.income
                          .path,
                        children: [
                          {
                            index: true,
                            loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                              await businessIncomeLoader({ queryClient, application, structure, node }),
                          },
                          {
                            path: paths.applications.application.business.entityStructure.roleTree.structure.node.income
                              .business.path,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/EditBusinessIncome.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.business.entityStructure.roleTree.structure.node.income
                              .person.path,
                            children: [
                              {
                                index: true,
                                lazy: async () =>
                                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/IncomeIndex.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.business.entityStructure.roleTree.structure.node
                                  .income.person.create.path,
                                children: [
                                  {
                                    index: true,
                                    lazy: async () =>
                                      await import('@nodifi/pages/Applications/Application/Consumer/Incomes/AddIncome.page').then(
                                        convertModule()
                                      ),
                                  },
                                ],
                              },
                              {
                                path: paths.applications.application.business.entityStructure.roleTree.structure.node
                                  .income.person.employment.path,
                                children: [
                                  {
                                    path: paths.applications.application.business.entityStructure.roleTree.structure
                                      .node.income.person.employment.create.path,
                                    lazy: async () =>
                                      await import('@nodifi/pages/Applications/Application/Consumer/Incomes/AddIncome.page').then(
                                        convertModule()
                                      ),
                                  },
                                  {
                                    path: paths.applications.application.business.entityStructure.roleTree.structure
                                      .node.income.person.employment.income.path,
                                    lazy: async () =>
                                      await import('@nodifi/pages/Applications/Application/Consumer/Incomes/EditIncome.page').then(
                                        convertModule()
                                      ),
                                  },
                                ],
                              },
                              {
                                path: paths.applications.application.business.entityStructure.roleTree.structure.node
                                  .income.person.income.path,
                                children: [
                                  {
                                    index: true,
                                    lazy: async () =>
                                      await import('@nodifi/pages/Applications/Application/Consumer/Incomes/EditIncome.page').then(
                                        convertModule()
                                      ),
                                  },
                                ],
                              },
                            ],
                          },
                        ],
                      },
                      {
                        path: paths.applications.application.business.entityStructure.roleTree.structure.node
                          .assetsAndLiabilities.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/AssetsAndLiabilities/AssetsAndLiabilitiesOverview.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.business.entityStructure.roleTree.structure.node
                              .assetsAndLiabilities.entity.path,
                            children: [
                              {
                                path: paths.applications.application.business.entityStructure.roleTree.structure.node
                                  .assetsAndLiabilities.entity.create.path,
                                lazy: async () =>
                                  await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AddAssetsAndLiabilities.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.business.entityStructure.roleTree.structure.node
                                  .assetsAndLiabilities.entity.asset.path,
                                children: [
                                  {
                                    path: paths.applications.application.business.entityStructure.roleTree.structure
                                      .node.assetsAndLiabilities.entity.asset.kind.path,
                                    children: [
                                      {
                                        path: paths.applications.application.business.entityStructure.roleTree.structure
                                          .node.assetsAndLiabilities.entity.asset.kind.edit.path,
                                        lazy: async () =>
                                          await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/EditAssetsAndLiabilities.page').then(
                                            convertModule()
                                          ),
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
                        path: paths.applications.application.business.entityStructure.roleTree.structure.node.expenses
                          .path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/CommercialAssetExpensesIndex.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.business.entityStructure.roleTree.structure.node
                              .expenses.edit.path,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/CommercialAssetExpensesWizard.page').then(
                                convertModule()
                              ),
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
            path: paths.applications.application.business.entityStructure.create.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeSelectEntity.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.business.entityStructure.create.business.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/RoleTree/AddBusinessSpv.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.business.entityStructure.create.individual.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/RoleTree/AddIndividualSpv.page').then(
                    convertModule()
                  ),
              },
            ],
          },
          {
            path: paths.applications.application.business.entityStructure.addPrimaryBorrower.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Business/EntityStructure/AddPrimaryBorrower.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.business.entityStructure.orphans.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/People/OrphanEntitiesIndex.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.business.references.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/References/ReferencesBrokerIndex.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.business.references.create.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/References/ReferencesBrokerAdd.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.business.references.reference.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/References/ReferencesBrokerEdit.page').then(
                convertModule()
              ),
          },
        ],
      },
    ],
  },
];
