import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsScoreSeekerOptionsSchemaType } from '../../schemas';

export type ScoreSeekerReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsScoreSeekerOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};

export const useEquifaxGetScoreSeekerReport = (id?: string) => {
  return useQuery<ScoreSeekerReportResponse>({
    queryKey: ['equifax', id, 'score-seeker-report'],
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
