import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';
export interface EquifaxReportResponse {
  data: App.Equifax.Data.EquifaxReportData[];
}

export const useEquifaxReports = () => {
  const { client } = useHttpClientContext();
  return useQuery<EquifaxReportResponse>({
    queryKey: ['getEquifaxReport'],
    queryFn: () => client.get('equifax'),
    refetchInterval: 20000,
  });
};
