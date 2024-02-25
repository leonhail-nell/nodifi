import { EquifaxReportStatusData } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export interface EquifacReportResponse {
  data: EquifaxReportStatusData[];
}

export const useEquifaxReport = () => {
  const { client } = useHttpClientContext();
  return useQuery<EquifacReportResponse>({
    queryKey: ['getEquifaxReport'],
    queryFn: () => client.get('equifax-report'),
    refetchInterval: 20000,
  });
};
