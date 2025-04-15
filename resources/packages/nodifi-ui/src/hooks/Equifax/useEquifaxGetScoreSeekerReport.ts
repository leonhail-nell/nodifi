import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsScoreSeekerOptionsSchemaType } from '../../schemas';

type ScoreSeekerReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsScoreSeekerOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};

export const useEquifaxGetScoreSeekerReport = (id?: string) => {
  const { client } = useHttpClientContext();
  return useQuery<ScoreSeekerReportResponse>({
    queryKey: ['equifax', id, 'score-seeker-report'],
    queryFn: () => client.get(`equifax/${id}`),
    enabled: !!id,
    refetchInterval: (data) => {
      if (data && (data.status === EquifaxEnumsStatus.Complete || data.status === EquifaxEnumsStatus.Failed)) {
        return false;
      } else {
        return 20000;
      }
    },
  });
};
