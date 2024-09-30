import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccommodationExpensesForPerson = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useAccommodationExpensesForPerson', application, person],
    queryFn: () =>
      client.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/people/${person}/expenses/accommodation`
      ),
    enabled: !!application,
  });
};
