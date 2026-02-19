import { clientApi } from '@nodifi/client-api';
import { toIsoDate } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditOpportunitySummarySchemaType } from '../schemas';

export const useUpdateOpportunitySummary = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application: string; data: EditOpportunitySummarySchemaType }) =>
      clientApi.patch<App.Crm.Deals.Data.Responses.OpportunitySummaryData>(`deals/${application}/opportunity-summary`, {
        ...data,
        approvalDate: toIsoDate(data.approvalDate),
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
    },
  });
};
