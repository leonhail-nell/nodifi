import { clientApi } from '@nodifi/client-api';
import { useQuery, useQueryClient } from '@tanstack/react-query';
import { EquifaxReportHistoryQuery, EquifaxReportHistoryResponseMeta } from '../../types';

export interface EquifaxReportResponse {
  data: App.Equifax.Data.EquifaxReportData[];
  links: unknown;
  meta: EquifaxReportHistoryResponseMeta;
}

export const useEquifaxReports = (query: EquifaxReportHistoryQuery) => {
  const queryClient = useQueryClient();

  return useQuery<EquifaxReportResponse>({
    queryKey: ['useEquifaxReports', query],
    queryFn: () => clientApi.get('equifax', query),
    refetchInterval: 20000,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'score-seeker-report'] });
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'ppsr-details'] });
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'apply-report'] });
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'beneficial-owner'] });
      queryClient.invalidateQueries({ queryKey: ['applications', undefined, 'insights'] });
    },
  });
};
