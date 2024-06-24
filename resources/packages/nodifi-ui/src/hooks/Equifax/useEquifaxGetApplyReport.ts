import { useHttpClientContext } from '@/providers';
import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsApplyOptionsSchemaType } from '@/schemas';
import { EquifaxEnumsStatus } from '@/types/enums';
import { useQuery } from '@tanstack/react-query';

type ApplyReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsApplyOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};
export const useEquifaxGetApplyReport = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<ApplyReportResponse>({
    queryKey: ['useEquifaxGetApplyReport', id],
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
