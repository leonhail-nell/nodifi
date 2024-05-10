import {
  AssetsAndLiabilitiesIndex,
  ExpensesIndex,
  IncomeIndex,
  PeopleIndex,
  PreferencesConsumerWizard,
  ReferencesBrokerIndex,
} from '@/pages';
import { RouteObject } from 'react-router-dom';

export const consumerApplicationRoutes = (): RouteObject[] => {
  return [
    {
      path: 'preferences-and-priorities',
      element: <PreferencesConsumerWizard />,
    },
    {
      path: 'people',
      element: <PeopleIndex />,
    },
    {
      path: 'income',
      element: <IncomeIndex />,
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
