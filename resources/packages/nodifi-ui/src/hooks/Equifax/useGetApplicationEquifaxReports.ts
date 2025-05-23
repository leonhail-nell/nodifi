import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationEquifaxReports = (application?: string, enabled: boolean = true) => {
  return useQuery<App.Equifax.Data.EquifaxReportRowData[]>({
    queryKey: ['equifax', application, 'reports'],
    queryFn: () => clientApi.get(`equifax/${application}/reports`),
    refetchInterval: (data?: App.Equifax.Data.EquifaxReportRowData[]) => {
      if (
        data?.some(
          (report) => report.status === EquifaxEnumsStatus.Pending || report.status === EquifaxEnumsStatus.Running
        )
      ) {
        return 20000;
      }

      return false;
    },
    refetchIntervalInBackground: true,
    enabled: !!application && enabled,
  });
};
