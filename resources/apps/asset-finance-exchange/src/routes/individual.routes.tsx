import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { ApplicationErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, RouteObject } from 'react-router';
import { guarantorRoutes } from './guarantor.routes';
import { individualApplicationLoader } from './loaders/individualApplicationLoader';
import { individualAssetsAndLiabilitiesLoader } from './loaders/individualAssetsAndLiabilitiesLoader';
import { individualIncomeLoader } from './loaders/individualIncomeLoader';
import { individualPeopleLoader } from './loaders/individualPeopleLoader';

export const individualRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.applications.application.individual.path,
    errorElement: <ApplicationErrorBoundary />,
    children: [
      {
        index: true,
        loader: async ({ params: { application } }: LoaderFunctionArgs) =>
          await individualApplicationLoader({ queryClient, application }),
      },
      {
        path: paths.applications.application.individual.preferencesAndPriorities.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Consumer/PreferencesConsumerWizard.page').then(
            convertModule()
          ),
      },
      {
        id: paths.applications.application.individual.people.path,
        path: paths.applications.application.individual.people.path,
        children: [
          {
            index: true,
            loader: async ({ params: { application } }: LoaderFunctionArgs) =>
              await individualPeopleLoader({ queryClient, application }),
          },
          {
            path: paths.applications.application.individual.people.person.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/People/PeopleIndex.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.people.create.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/People/AddPersonConsumer.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.people.orphans.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/People/OrphanEntitiesIndex.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.individual.income.path,
        children: [
          {
            index: true,
            loader: async ({ params: { application } }: LoaderFunctionArgs) =>
              await individualIncomeLoader({ queryClient, application }),
          },
          {
            path: paths.applications.application.individual.income.person.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/IncomeIndex.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.income.person.create.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/AddIncome.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.income.person.employment.path,
                children: [
                  {
                    path: paths.applications.application.individual.income.person.employment.create.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Consumer/Incomes/AddIncome.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.individual.income.person.employment.income.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Consumer/Incomes/EditIncome.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
              {
                path: paths.applications.application.individual.income.person.income.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/Incomes/EditIncome.page').then(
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
            index: true,
            loader: async ({ params: { application } }: LoaderFunctionArgs) =>
              await individualAssetsAndLiabilitiesLoader({ queryClient, application }),
          },
          {
            path: paths.applications.application.individual.assetsAndLiabilities.household.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.assetsAndLiabilities.household.create.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AddAssetsAndLiabilities.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.assetsAndLiabilities.household.asset.path,
                children: [
                  {
                    path: paths.applications.application.individual.assetsAndLiabilities.household.asset.kind.path,
                    children: [
                      {
                        path: paths.applications.application.individual.assetsAndLiabilities.household.asset.kind.edit
                          .path,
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
          {
            path: paths.applications.application.individual.assetsAndLiabilities.person.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.assetsAndLiabilities.person.create.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Consumer/AssetsAndLiabilities/AddAssetsAndLiabilities.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.individual.assetsAndLiabilities.person.asset.path,
                children: [
                  {
                    path: paths.applications.application.individual.assetsAndLiabilities.person.asset.kind.path,
                    children: [
                      {
                        path: paths.applications.application.individual.assetsAndLiabilities.person.asset.kind.edit
                          .path,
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
        path: paths.applications.application.individual.expenses.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/Expenses/ExpensesIndex.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.expenses.edit.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/Expenses/ExpensesWizard.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.individual.references.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/References/ReferencesBrokerIndex.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.references.create.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/References/ReferencesBrokerAdd.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.individual.references.reference.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Consumer/References/ReferencesBrokerEdit.page').then(
                convertModule()
              ),
          },
        ],
      },
      ...guarantorRoutes({ queryClient }),
    ],
  },
];
