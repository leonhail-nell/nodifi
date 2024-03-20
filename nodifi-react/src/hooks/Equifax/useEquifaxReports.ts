import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export interface EquifacReportResponse {
  data: App.Equifax.Data.EquifaxReportData[];
}

export const useEquifaxReports = () => {
  const { client } = useHttpClientContext();
  return useQuery<EquifacReportResponse>({
    queryKey: ['getEquifaxReport'],
    queryFn: () => client.get('equifax-reports'),
    refetchInterval: 20000,
  });
};
