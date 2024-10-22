import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccommodationExpensesForPerson = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'people', person, 'expenses', 'accommodation'],
    queryFn: () =>
      client.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/people/${person}/expenses/accommodation`
      ),
    enabled: !!application,
  });
};
