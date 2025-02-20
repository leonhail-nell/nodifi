import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEquifaxSummary = (options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Equifax.ReportSummary.Data.ReportSummaryData>({
    queryKey: ['equifax', 'summary'],
    queryFn: () => client.get(`equifax/summary`),
    ...options,
  });
};
