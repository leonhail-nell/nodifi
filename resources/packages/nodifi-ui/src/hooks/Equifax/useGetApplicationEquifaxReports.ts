import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationEquifaxReports = (
  application?: string,
  enabled: boolean = true,
  filter?: {
    personId?: string;
    businessId?: string;
    purchaseId?: string;
  }
) => {
  return useQuery<App.Equifax.Data.EquifaxReportRowData[]>({
    queryKey: ['equifax', application, 'reports', filter?.personId, filter?.businessId, filter?.purchaseId],
    queryFn: () =>
      clientApi.get(`equifax/${application}/reports`, {
        personId: filter?.personId,
        businessId: filter?.businessId,
        purchaseId: filter?.purchaseId,
      }),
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
