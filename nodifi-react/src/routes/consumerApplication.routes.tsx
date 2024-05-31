import {
  AddPersonConsumer,
  AssetsAndLiabilitiesIndex,
  ExpensesIndex,
  IncomeIndex,
  IncomeLayout,
  PeopleIndex,
  PeopleLayout,
  PreferencesConsumerWizard,
  ReferencesBrokerIndex,
} from '@/pages';
import { RouteObject } from 'react-router-dom';
import { PeopleLoader } from './loaders';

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
          element: <PeopleLayout />,
          children: [
            {
              path: ':person',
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
      ],
    },
    {
      path: 'income',
      element: <IncomeLayout />,
      children: [
        {
          path: ':person',
          element: <IncomeIndex />,
        },
      ],
    },
    {
      path: 'assets-and-liabilities',
      element: <AssetsAndLiabilitiesIndex />,
    },
    {
      path: 'expenses',
      element: <ExpensesIndex />,
    },
    {
      path: 'references',
      element: <ReferencesBrokerIndex />,
    },
  ];
};
