import {
  AddIncome,
  AddPersonConsumer,
  AssetsAndLiabilitiesIndex,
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
import { RouteObject } from 'react-router-dom';

export const consumerApplicationRoutes = (): RouteObject[] => {
  return [
    {
      path: 'preferences-and-priorities',
      element: <PreferencesConsumerWizard />,
    },
    {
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
      path: 'assets-and-liabilities',
      element: <AssetsAndLiabilitiesIndex />,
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
