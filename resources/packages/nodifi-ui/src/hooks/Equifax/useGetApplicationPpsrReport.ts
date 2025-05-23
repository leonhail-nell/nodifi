import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationPpsrReport = (application?: string, reportId?: string, enabled: boolean = true) => {
  return useQuery<App.Equifax.Data.Responses.PpsrEquifaxReportData>({
    queryKey: ['equifax', application, 'reports', reportId, 'ppsr'],
    queryFn: () => clientApi.get(`equifax/${application}/reports/ppsr/${reportId}`),
    refetchInterval: (data?: App.Equifax.Data.Responses.PpsrEquifaxReportData) => {
      if (data?.status === EquifaxEnumsStatus.Pending || data?.status === EquifaxEnumsStatus.Running) {
        return 10000;
      }

      return false;
    },
    refetchIntervalInBackground: true,
    enabled: !!application && !!reportId && enabled,
  });
};
