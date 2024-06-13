import { IncomeTableRowData } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

type MockIncomeData = {
  current: IncomeTableRowData[];
  previous: IncomeTableRowData[];
};

export const useIncome = (application?: string, person?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<MockIncomeData>({
    queryKey: ['useApplicant', application, person],
    queryFn: () => client.get(`applications/${application}/forms/income/${person}`),
    enabled: !!application,
    ...options,
  });
};
