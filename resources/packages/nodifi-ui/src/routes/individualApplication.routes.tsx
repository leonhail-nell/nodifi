import { RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary } from '../components';
import {
  AddAssetsAndLiabilities,
  AddIncome,
  AddPersonConsumer,
  AssetsAndLiabilitiesIndex,
  AssetsAndLiabilitiesLayout,
  EditAssetsAndLiabilities,
  EditIncome,
  ExpensesIndex,
  ExpensesWizard,
  IncomeIndex,
  IncomeLayout,
  PeopleIndex,
  PeopleLayout,
  PreferencesConsumerWizard,
  ReferencesBrokerAdd,
  ReferencesBrokerEdit,
  ReferencesBrokerIndex,
} from '../pages';
import { AssetsAndLiabilitiesLoader, IncomeLoader, IndividualApplicationLoader, PeopleLoader } from './loaders';

export const individualApplicationRoutes = (): RouteObject[] => {
  return [
    {
      path: 'individual',
      errorElement: <ApplicationErrorBoundary />,
      children: [
        {
          index: true,
          element: <IndividualApplicationLoader />,
        },
        {
          path: 'preferences-and-priorities',
          element: <PreferencesConsumerWizard />,
        },
        {
          id: 'people',
          path: 'people',
          children: [
            {
              index: true,
              element: <PeopleLoader />,
            },
            {
              path: ':person',
              element: <PeopleLayout />,
              children: [
                {
                  index: true,
                  element: <PeopleIndex />,
                },
              ],
            },
            {
              path: 'create',
              element: <AddPersonConsumer />,
            },
          ],
        },
        {
          path: 'income',
          children: [
            {
              index: true,
              element: <IncomeLoader />,
            },
            {
              path: ':person',
              children: [
                {
                  element: <IncomeLayout />,
                  children: [
                    {
                      index: true,
                      element: (
                        <IncomeIndex
                          nextButtonProps={{ to: '../../assets-and-liabilities' }}
                          backButtonProps={{ to: '../../people' }}
                        />
                      ),
                    },
                  ],
                },
                {
                  path: 'create',
                  children: [
                    {
                      index: true,
                      element: <AddIncome />,
                    },
                  ],
                },
                {
                  path: 'employment',
                  children: [
                    {
                      path: 'create',
                      element: <AddIncome />,
                    },
                    {
                      path: ':income',
                      element: <EditIncome />,
                    },
                  ],
                },
                {
                  path: ':income',
                  children: [
                    {
                      index: true,
                      element: <EditIncome />,
                    },
                  ],
                },
              ],
            },
          ],
        },
        {
          id: 'assetsAndLiabilities',
          path: 'assets-and-liabilities',
          children: [
            {
              index: true,
              element: <AssetsAndLiabilitiesLoader />,
            },
            {
              element: <AssetsAndLiabilitiesLayout />,
              children: [
                {
                  path: 'household',
                  element: <AssetsAndLiabilitiesIndex household />,
                },
                {
                  path: ':person',
                  element: <AssetsAndLiabilitiesIndex />,
                },
              ],
            },
            {
              path: 'household',
              children: [
                {
                  path: 'create',
                  element: <AddAssetsAndLiabilities household backButtonProps={{ to: '../' }} />,
                },
                {
                  path: ':asset',
                  children: [
                    {
                      path: ':kind',
                      children: [
                        {
                          path: 'edit',
                          element: <EditAssetsAndLiabilities backButtonProps={{ to: '../../../' }} />,
                        },
                      ],
                    },
                  ],
                },
              ],
            },
            {
              path: ':person',
              children: [
                {
                  path: 'create',
                  element: <AddAssetsAndLiabilities backButtonProps={{ to: '../' }} />,
                },
                {
                  path: ':asset',
                  children: [
                    {
                      path: ':kind',
                      children: [
                        {
                          path: 'edit',
                          element: <EditAssetsAndLiabilities backButtonProps={{ to: '../../../' }} />,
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
          path: 'expenses',
          children: [
            {
              index: true,
              element: (
                <ExpensesIndex
                  nextButtonProps={{ to: '../references' }}
                  backButtonProps={{ to: '../assets-and-liabilities' }}
                />
              ),
            },
            {
              path: 'edit',
              element: <ExpensesWizard />,
            },
          ],
        },
        {
          path: 'references',
          children: [
            {
              index: true,
              element: <ReferencesBrokerIndex backButtonProps={{ to: '../expenses' }} />,
            },
            {
              path: 'create',
              element: <ReferencesBrokerAdd />,
            },
            {
              path: ':reference',
              element: <ReferencesBrokerEdit />,
            },
          ],
        },
      ],
    },
  ];
};
