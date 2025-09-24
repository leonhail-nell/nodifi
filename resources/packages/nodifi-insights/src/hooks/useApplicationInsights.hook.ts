import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useApplicationInsights = (application?: string) => {
  return useQuery<App.Insights.Data.Responses.InsightData[]>({
    queryKey: ['applications', application, 'insights'],
    queryFn: () => clientApi.get(`applications/${application}/insights`),
    enabled: !!application,
  });
};
