import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsScoreSeekerOptionsSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

type ScoreSeekerReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsScoreSeekerOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};
export const useEquifaxGetScoreSeekerReport = (id?: string, enabled?: boolean) => {
  const { client } = useHttpClientContext();
  return useQuery<ScoreSeekerReportResponse>({
    queryKey: ['getEquifaxScoreSeekerReport'],
    queryFn: () => client.get(`equifax/${id}`),
    refetchInterval: 20000,
    enabled: !!id && !!enabled,
  });
};
