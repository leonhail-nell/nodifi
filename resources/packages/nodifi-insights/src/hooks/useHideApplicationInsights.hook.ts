import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface HideApplicationInsightRequest {
  application?: string;
  insight?: string;
}

export const useHideApplicationInsights = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, insight }: HideApplicationInsightRequest) =>
      clientApi.post<App.Insights.Data.Responses.InsightData>(`applications/${application}/insights/${insight}/hide`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'insights'] });
    },
  });
};
