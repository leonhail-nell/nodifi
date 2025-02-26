import { useHttpClientContext } from '@/providers';
import { EditLoanPayoutSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdatePayoutDetailsRequest = {
  application?: string;
  data: EditLoanPayoutSchemaType;
};

export const useUpdatePayoutDetails = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdatePayoutDetailsRequest) =>
      client.patch(`applications/${application}/enablement/payout-details`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
