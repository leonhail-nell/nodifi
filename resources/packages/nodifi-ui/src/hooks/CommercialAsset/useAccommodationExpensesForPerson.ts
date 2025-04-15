import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { QueryKeys } from '../../utils';

export const useAccommodationExpensesForPerson = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: QueryKeys.applications.forms.people.expensesAccommodation(application ?? '', person ?? ''),
    queryFn: () => {
      return client.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/people/${person}/expenses/accommodation`
      );
    },
    enabled: !!application && !!person,
  });
};
