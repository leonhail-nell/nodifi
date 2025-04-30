import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../utils';

export const useAccommodationExpensesForPerson = (application?: string, person?: string) => {
  return useQuery({
    queryKey: QueryKeys.applications.forms.people.expensesAccommodation(application ?? '', person ?? ''),
    queryFn: () => {
      return clientApi.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/people/${person}/expenses/accommodation`
      );
    },
    enabled: !!application && !!person,
  });
};
