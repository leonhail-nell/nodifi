import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsApplyOptionsSchemaType } from '../../schemas';

export type ApplyReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsApplyOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};

export const useEquifaxGetApplyReport = (id?: string) => {
  return useQuery<ApplyReportResponse>({
    queryKey: ['equifax', id, 'apply-report'],
    queryFn: () => clientApi.get(`equifax/${id}`),
    enabled: !!id,
    refetchInterval: (query) => {
      const data = query.state.data;
      if (data && (data.status === EquifaxEnumsStatus.Complete || data.status === EquifaxEnumsStatus.Failed)) {
        return false;
      } else {
        return 20000;
      }
    },
  });
};
