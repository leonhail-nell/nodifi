import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccommodationExpenses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useAccommodationExpenses', application],
    queryFn: () =>
      client.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/expenses/accommodation`
      ),
    enabled: !!application,
  });
};
