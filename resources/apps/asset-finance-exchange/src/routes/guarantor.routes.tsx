import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';
import { businessIncomeLoader } from './loaders/businessIncomeLoader';
import { guarantorLoader } from './loaders/guarantorLoader';
import { roleTreeEditDetailsLoader } from './loaders/roleTreeEditDetailsLoader';

export const guarantorRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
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
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/RoleTree/GuarantorRoleTreeLayout.page').then(
            convertModule()
          ),
        children: [
          {
            path: paths.applications.application.individual.guarantor.roleTree.structure.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeIndex.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.guarantor.roleTree.structure.node.path,
                children: [
                  {
                    index: true,
                    loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                      redirect(
                        paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                          application,
                          structure,
                          node
                        )
                      ),
                  },
                  {
                    path: paths.applications.application.individual.guarantor.roleTree.structure.node.details.path,
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                          await roleTreeEditDetailsLoader({ queryClient, application, structure, node }),
                      },
                      {
                        path: paths.applications.application.individual.guarantor.roleTree.structure.node.details.person
                          .path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditPersonDetails.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.individual.guarantor.roleTree.structure.node.details
                          .business.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditBusinessDetails.page').then(
                            convertModule()
                          ),
                      },
                    ],
                  },
                  {
                    path: paths.applications.application.individual.guarantor.roleTree.structure.node.income.path,
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                          await businessIncomeLoader({ queryClient, application, structure, node }),
                      },
                      {
                        path: paths.applications.application.individual.guarantor.roleTree.structure.node.income
                          .business.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/EditBusinessIncome.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.individual.guarantor.roleTree.structure.node.income.person
                          .path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/Consumer/Incomes/IncomeIndex.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.individual.guarantor.roleTree.structure.node.income
                              .person.create.path,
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
                            path: paths.applications.application.individual.guarantor.roleTree.structure.node.income
                              .person.employment.path,
                            children: [
                              {
                                path: paths.applications.application.individual.guarantor.roleTree.structure.node.income
                                  .person.employment.create.path,
                                lazy: async () =>
                                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/AddIncome.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.individual.guarantor.roleTree.structure.node.income
                                  .person.employment.income.path,
                                lazy: async () =>
                                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/EditIncome.page').then(
                                    convertModule()
                                  ),
                              },
                            ],
                          },
                          {
                            path: paths.applications.application.individual.guarantor.roleTree.structure.node.income
                              .person.income.path,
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
                    path: paths.applications.application.individual.guarantor.roleTree.structure.node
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
                        path: paths.applications.application.individual.guarantor.roleTree.structure.node
                          .assetsAndLiabilities.entity.path,
                        children: [
                          {
                            path: paths.applications.application.individual.guarantor.roleTree.structure.node
                              .assetsAndLiabilities.entity.create.path,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AddAssetsAndLiabilities.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.individual.guarantor.roleTree.structure.node
                              .assetsAndLiabilities.entity.asset.path,
                            children: [
                              {
                                path: paths.applications.application.individual.guarantor.roleTree.structure.node
                                  .assetsAndLiabilities.entity.asset.kind.path,
                                children: [
                                  {
                                    path: paths.applications.application.individual.guarantor.roleTree.structure.node
                                      .assetsAndLiabilities.entity.asset.kind.edit.path,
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
                    path: paths.applications.application.individual.guarantor.roleTree.structure.node.expenses.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/CommercialAssetExpensesIndex.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.individual.guarantor.roleTree.structure.node.expenses.edit
                          .path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/CommercialAssetExpensesWizard.page').then(
                            convertModule()
                          ),
                      },
                    ],
                  },
                  {
                    path: paths.applications.application.individual.guarantor.roleTree.structure.node.personCreate.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeAddPerson.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.individual.guarantor.roleTree.structure.node.businessCreate
                      .path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeAddBusiness.page').then(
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
        path: paths.applications.application.individual.guarantor.create.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeSelectEntity.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.guarantor.create.business.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/Guarantor/GuarantorRoleTreeAddBusiness.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.guarantor.create.individual.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/Guarantor/GuarantorRoleTreeAddPerson.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.individual.guarantor.noGuarantor.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Consumer/Guarantor/NoGuarantor.page').then(
            convertModule()
          ),
      },
    ],
  },
];
