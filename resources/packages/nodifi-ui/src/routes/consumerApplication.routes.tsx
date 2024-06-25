import {
  AddIncome,
  AddPersonConsumer,
  AssetsAndLiabilitiesIndex,
  AssetsAndLiabilitiesLayout,
  EditAssetsAndLiabilities,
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
} from '@/pages';
import { IncomeLoader, PeopleLoader } from '@/routes';
import { Navigate, RouteObject } from 'react-router-dom';

export const consumerApplicationRoutes = (): RouteObject[] => {
  return [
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
                  element: <IncomeIndex />,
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
          element: <Navigate to={'./household'} />,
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
          path: 'create',
          element: <EditAssetsAndLiabilities />,
        },
        {
          path: ':asset',
          children: [
            {
              path: 'edit',
              element: <EditAssetsAndLiabilities />,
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
          element: <ExpensesIndex />,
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
          element: <ReferencesBrokerIndex />,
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
  ];
};
