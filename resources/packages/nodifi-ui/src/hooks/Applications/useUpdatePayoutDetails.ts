import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditLoanPayoutSchemaType } from '../../schemas';

type useUpdatePayoutDetailsRequest = {
  application?: string;
  data: EditLoanPayoutSchemaType;
};

export const useUpdatePayoutDetails = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdatePayoutDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/payout-details`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
