import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAccommodationExpenses = (application?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'expenses', 'accommodation'],
    queryFn: () =>
      clientApi.get<App.ApplicationForms.Expenses.Data.Responses.ExpenseData[]>(
        `applications/${application}/forms/expenses/accommodation`
      ),
    enabled: !!application,
  });
};
