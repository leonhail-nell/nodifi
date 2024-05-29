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
import { HttpClientInterface } from '@/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject, redirect } from 'react-router-dom';

export const consumerApplicationRoutes = (client: HttpClientInterface, queryClient?: QueryClient): RouteObject[] => {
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
          loader: async ({ params: { application } }) => {
            const applicants = await queryClient?.fetchQuery({
              queryFn: () =>
                client.get<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>(
                  `applications/${application}/forms/people/applicants`
                ),
              queryKey: ['useApplicants', application],
            });

            return redirect(`./${applicants?.[0]?.entity.id}`);
          },
        },
        {
          path: ':person',
          element: <PeopleLayout />,
          loader: async ({ params: { application } }) => {
            return await (queryClient?.fetchQuery({
              queryFn: () =>
                client.get<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>(
                  `applications/${application}/forms/people/applicants`
                ),
              queryKey: ['useApplicants', application],
            }) ?? []);
          },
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
