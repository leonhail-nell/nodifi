import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationApplyReport = (application?: string, reportId?: string, enabled: boolean = true) => {
  return useQuery<App.Equifax.Data.Responses.ApplyEquifaxReportData>({
    queryKey: ['equifax', application, 'reports', reportId, 'apply'],
    queryFn: () => clientApi.get(`equifax/${application}/reports/apply/${reportId}`),
    refetchInterval: (data?: App.Equifax.Data.Responses.ApplyEquifaxReportData) => {
      if (data?.status === EquifaxEnumsStatus.Pending || data?.status === EquifaxEnumsStatus.Running) {
        return 10000;
      }

      return false;
    },
    refetchIntervalInBackground: true,
    enabled: !!application && !!reportId && enabled,
  });
};
