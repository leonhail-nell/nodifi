import { EquifaxScoreSeekerDetailsData, ScoreSeekerReportResponseFailedData } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

// TODO: will update the types once the BE is merged to prod
type ScoreSeekerReportResponse = App.Equifax.Data.EquifaxReportData & {
  response: EquifaxScoreSeekerDetailsData & ScoreSeekerReportResponseFailedData;
};

export const useEquifaxGetScoreSeekerReport = (id?: string, enabled?: boolean) => {
  const { client } = useHttpClientContext();
  return useQuery<ScoreSeekerReportResponse>({
    queryKey: ['getEquifaxScoreSeekerReport'],
    queryFn: () => client.get(`equifax/score-seeker/${id}`),
    refetchInterval: 20000,
    enabled: !!id && !!enabled,
  });
};
