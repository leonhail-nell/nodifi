import { clientApi } from '@nodifi/client-api';
import { toIsoDate } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ChangeApplicationStatusSchemaType } from '../../schemas';

interface useChangeApplicationStatusRequest {
  application?: string;
  data: ChangeApplicationStatusSchemaType;
}

export const useChangeApplicationStatus = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationStatusRequest) =>
      clientApi.patch(`applications/${application}/enablement/change-stage-and-status`, {
        ...data,
        submittedDate: toIsoDate(data.submittedDate),
        approvedDate: toIsoDate(data.approvedDate),
        settlementDate: toIsoDate(data.settlementDate),
        closedReason: data.closedReason,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
