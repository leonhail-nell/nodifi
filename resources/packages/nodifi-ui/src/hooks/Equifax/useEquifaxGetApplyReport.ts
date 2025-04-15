import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsApplyOptionsSchemaType } from '../../schemas';

type ApplyReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsApplyOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};

export const useEquifaxGetApplyReport = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<ApplyReportResponse>({
    queryKey: ['equifax', id, 'apply-report'],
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
