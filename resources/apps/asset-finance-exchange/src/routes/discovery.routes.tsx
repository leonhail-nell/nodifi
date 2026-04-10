import { clientApi } from '@nodifi/client-api';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { ErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';
import { businessIncomeLoader } from './loaders/businessIncomeLoader';
import { discoveryLoader } from './loaders/discoveryLoader';
import { roleTreeEditDetailsLoader } from './loaders/roleTreeEditDetailsLoader';

export const discoveryRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.applications.application.commercial.discovery.path,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        loader: async ({ params: { application, structure } }: LoaderFunctionArgs) =>
          await discoveryLoader({ queryClient, application, structure }),
      },
      {
        path: paths.applications.application.commercial.discovery.roleTree.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/RoleTreeLayout.page').then(
            convertModule()
          ),
        children: [
          {
            path: paths.applications.application.commercial.discovery.roleTree.structure.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeIndex.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.commercial.discovery.roleTree.structure.node.path,
                children: [
                  {
                    index: true,
                    loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                      redirect(
                        paths.applications.application.commercial.discovery.roleTree.structure.node.details.href(
                          application,
                          structure,
                          node
                        )
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.details.path,
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                          await roleTreeEditDetailsLoader({ queryClient, application, structure, node }),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node.details.person
                          .path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditPersonDetails.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node.details
                          .business.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditBusinessDetails.page').then(
                            convertModule()
                          ),
                      },
                    ],
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.businessDetails
                      .path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeEditPersonBusinessDetails.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.financialData
                      .path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialData.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node
                      .financialDocumentImport.path,
                    loader: async () => {
                      const userData = await queryClient.fetchQuery<{
                        user: App.Data.UserData;
                        tenant: App.Data.TenantData;
                      }>({
                        queryKey: ['users', 'current-user'],
                        queryFn: () => clientApi.get('users/current-user'),
                      });

                      if (!userData?.user.features.financialScorecardImport) {
                        throw new Error('Unathorized feature access.');
                      }
                    },
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialDocumentImport.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.personCreate.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeAddPerson.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.businessCreate
                      .path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeAddBusiness.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.financialAnalysis
                      .path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/FinancialAnalysisLayout.page').then(
                        convertModule()
                      ),
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                          redirect(
                            paths.applications.application.commercial.discovery.roleTree.structure.node.financialAnalysis.profitability.href(
                              application,
                              structure,
                              node
                            )
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .financialAnalysis.profitability.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/Profitability.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .financialAnalysis.cashFlow.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/CashFlow.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .financialAnalysis.fundingDebtServicing.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/FundingAndDebtServicing.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .financialAnalysis.businessValue.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/BusinessValue.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .financialAnalysis.industryAnalysis.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/IndustryAnalysis.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .financialAnalysis.observations.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/Observations.page').then(
                            convertModule()
                          ),
                      },
                    ],
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.income.path,
                    children: [
                      {
                        index: true,
                        loader: async ({ params: { application, structure, node } }: LoaderFunctionArgs) =>
                          await businessIncomeLoader({ queryClient, application, structure, node }),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node.income
                          .business.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/EditBusinessIncome.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node.income.person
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
                            path: paths.applications.application.commercial.discovery.roleTree.structure.node.income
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
                            path: paths.applications.application.commercial.discovery.roleTree.structure.node.income
                              .person.employment.path,
                            children: [
                              {
                                path: paths.applications.application.commercial.discovery.roleTree.structure.node.income
                                  .person.employment.create.path,
                                lazy: async () =>
                                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/AddIncome.page').then(
                                    convertModule()
                                  ),
                              },
                              {
                                path: paths.applications.application.commercial.discovery.roleTree.structure.node.income
                                  .person.employment.income.path,
                                lazy: async () =>
                                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/EditIncome.page').then(
                                    convertModule()
                                  ),
                              },
                            ],
                          },
                          {
                            path: paths.applications.application.commercial.discovery.roleTree.structure.node.income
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
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node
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
                        path: paths.applications.application.commercial.discovery.roleTree.structure.node
                          .assetsAndLiabilities.entity.path,
                        children: [
                          {
                            path: paths.applications.application.commercial.discovery.roleTree.structure.node
                              .assetsAndLiabilities.entity.create.path,
                            lazy: async () =>
                              await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AddAssetsAndLiabilities.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.commercial.discovery.roleTree.structure.node
                              .assetsAndLiabilities.entity.asset.path,
                            children: [
                              {
                                path: paths.applications.application.commercial.discovery.roleTree.structure.node
                                  .assetsAndLiabilities.entity.asset.kind.path,
                                children: [
                                  {
                                    path: paths.applications.application.commercial.discovery.roleTree.structure.node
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
                    path: paths.applications.application.commercial.discovery.roleTree.structure.node.expenses.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/RoleTree/Structure/CommercialAssetExpensesIndex.page').then(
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
            path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup.path,
            id: 'role-tree/consolidated-group',
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Commercial/Discovery/ConsolidatedGroupOverviewIndex.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup.financialData.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialData.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup.financialAnalysis
                  .path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/FinancialAnalysisLayout.page').then(
                    convertModule()
                  ),
                children: [
                  {
                    index: true,
                    loader: async ({ params: { application } }: LoaderFunctionArgs) =>
                      redirect(
                        paths.applications.application.commercial.discovery.roleTree.consolidatedGroup.financialAnalysis.profitability.href(
                          application
                        )
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup
                      .financialAnalysis.profitability.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/Profitability.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup
                      .financialAnalysis.cashFlow.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/CashFlow.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup
                      .financialAnalysis.fundingDebtServicing.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/FundingAndDebtServicing.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup
                      .financialAnalysis.businessValue.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/BusinessValue.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup
                      .financialAnalysis.industryAnalysis.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/IndustryAnalysis.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.commercial.discovery.roleTree.consolidatedGroup
                      .financialAnalysis.observations.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Commercial/Discovery/FinancialAnalysis/Observations.page').then(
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
        path: paths.applications.application.commercial.discovery.spvCreate.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/RoleTree/Structure/RoleTreeSelectEntity.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.discovery.spvCreate.organisation.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/RoleTree/AddBusinessSpv.page').then(convertModule()),
          },
          {
            path: paths.applications.application.commercial.discovery.spvCreate.individual.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/RoleTree/AddIndividualSpv.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.commercial.discovery.noPrimaryEntity.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/NoPrimaryEntity.page').then(convertModule()),
      },
      {
        path: paths.applications.application.commercial.discovery.orphans.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Consumer/People/OrphanEntitiesIndex.page').then(
            convertModule()
          ),
      },
    ],
  },
];
