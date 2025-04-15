import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useAccommodationExpenses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'expenses', 'accommodation'],
    queryFn: () =>
      client.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/expenses/accommodation`
      ),
    enabled: !!application,
  });
};
