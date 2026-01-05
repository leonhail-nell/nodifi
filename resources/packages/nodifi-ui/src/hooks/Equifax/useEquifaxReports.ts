import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { EquifaxReportHistoryQuery, EquifaxReportHistoryResponseMeta } from '../../types';

interface EquifaxReportResponse {
  data: App.Equifax.Data.EquifaxReportData[];
  links: unknown;
  meta: EquifaxReportHistoryResponseMeta;
}

export const useEquifaxReports = (query: EquifaxReportHistoryQuery) => {
  return useQuery<EquifaxReportResponse>({
    queryKey: ['useEquifaxReports', query],
    queryFn: () => clientApi.get('equifax', query),
    refetchInterval: 20000,
  });
};
