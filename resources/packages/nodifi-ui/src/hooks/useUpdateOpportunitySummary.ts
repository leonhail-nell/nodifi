import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditConditionsSchemaType } from '../schemas';

export const useUpdateOpportunitySummary = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application: string; data: EditConditionsSchemaType }) =>
      clientApi.patch<App.Crm.Deals.Data.Responses.OpportunitySummaryData, EditConditionsSchemaType>(
        `deals/${application}/opportunity-summary`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
    },
  });
};
