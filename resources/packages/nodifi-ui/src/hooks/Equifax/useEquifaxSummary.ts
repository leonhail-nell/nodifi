import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

type EquifaxSummaryRequest = {
  dateFrom: string;
  dateTo: string;
};

export const useEquifaxSummary = (filters?: EquifaxSummaryRequest) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Equifax.ReportSummary.Data.ReportSummaryData>({
    queryKey: ['equifax', 'summary', filters],
    queryFn: () => client.get(`equifax/summary`, filters),
  });
};
