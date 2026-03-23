import { clientApi } from '@nodifi/client-api';
import { toIsoDate } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
import { EditOpportunitySummarySchemaType } from '../schemas';

export const useUpdateOpportunitySummary = () => {
  return useMutation({
    mutationFn: ({ application, data }: { application: string; data: EditOpportunitySummarySchemaType }) =>
      clientApi.patch<App.Crm.Deals.Data.Responses.OpportunitySummaryData>(`deals/${application}/opportunity-summary`, {
        ...data,
        approvalDate: toIsoDate(data.approvalDate),
      }),
  });
};
