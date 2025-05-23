import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationBusinessReport = (application?: string, reportId?: string, enabled: boolean = true) => {
  return useQuery<App.Equifax.Data.DTO.BusinessReportData>({
    queryKey: ['equifax', application, 'reports', reportId, 'business'],
    queryFn: () => clientApi.get(`equifax/${application}/reports/business/${reportId}`),
    refetchInterval: (data?: App.Equifax.Data.DTO.BusinessReportData) => {
      if (data?.status === EquifaxEnumsStatus.Pending || data?.status === EquifaxEnumsStatus.Running) {
        return 10000;
      }

      return false;
    },
    refetchIntervalInBackground: true,
    enabled: !!application && !!reportId && enabled,
  });
};
