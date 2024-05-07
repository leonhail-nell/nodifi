import { EquifaxReportRequestDetailsSchemaType, EquifaxReportsApplyOptionsSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

type ApplyReportResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
  formRequest: EquifaxReportsApplyOptionsSchemaType & EquifaxReportRequestDetailsSchemaType;
};
export const useEquifaxGetApplyReport = (id?: string, enabled?: boolean) => {
  const { client } = useHttpClientContext();
  return useQuery<ApplyReportResponse>({
    queryKey: ['getEquifaxApplyReport'],
    queryFn: () => client.get(`equifax/${id}`),
    refetchInterval: 20000,
    enabled: !!id && !!enabled,
  });
};
