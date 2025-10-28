import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface HideApplicationInsightRequest {
  application?: string;
  insight?: string;
  forceHide?: boolean;
}

export const useHideApplicationInsights = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, insight }: HideApplicationInsightRequest) =>
      clientApi.post<App.Insights.Data.Responses.InsightData>(`applications/${application}/insights/${insight}/hide`),
    onMutate: async ({ application, insight, forceHide }) => {
      await queryClient.cancelQueries({ queryKey: ['applications', application, 'insights'] });

      const previousInsights = queryClient.getQueryData<App.Insights.Data.Responses.InsightData[]>([
        'applications',
        application,
        'insights',
      ]);

      const updatedInsights = previousInsights?.map((i) => {
        if (i.id === insight) {
          i.isHidden = !!forceHide;
        }

        return i;
      });

      queryClient.setQueryData(['applications', application, 'insights'], updatedInsights);
    },
    onSuccess: (_, { application }) =>
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'insights'] }),
  });
};
