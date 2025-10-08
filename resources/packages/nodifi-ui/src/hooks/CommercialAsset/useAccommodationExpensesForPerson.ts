import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useAccommodationExpensesForPerson = (application?: string, person?: string) => {
  return useQuery({
    queryKey: queryKeys.applications.forms.people.expensesAccommodation(application ?? '', person ?? ''),
    queryFn: () => {
      return clientApi.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/people/${person}/expenses/accommodation`
      );
    },
    enabled: !!application && !!person,
  });
};
