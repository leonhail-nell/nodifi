import { useHttpClientContext } from '@/providers';
import { EquifaxReportHistoryQuery, EquifaxReportHistoryResponseMeta } from '@/types';
import { useQuery, useQueryClient } from '@tanstack/react-query';

export interface EquifaxReportResponse {
  data: App.Equifax.Data.EquifaxReportData[];
  links: unknown;
  meta: EquifaxReportHistoryResponseMeta;
}

export const useEquifaxReports = (query: EquifaxReportHistoryQuery) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useQuery<EquifaxReportResponse>({
    queryKey: ['getEquifaxReport'],
    queryFn: () => client.get('equifax', query),
    refetchInterval: 20000,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['getEquifaxScoreSeekerReport'] });
      queryClient.invalidateQueries({ queryKey: ['getEquifaxApplyReport'] });
    },
  });
};
