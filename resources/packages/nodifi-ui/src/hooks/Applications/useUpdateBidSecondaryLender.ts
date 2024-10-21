import { useHttpClientContext } from '@/providers';
import { EditBidSecondaryLenderFormSchema } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseUpdateBidSecondaryLenderRequest = {
  application?: string;
  data: EditBidSecondaryLenderFormSchema;
};

export const useUpdateBidSecondaryLender = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidSecondaryLenderRequest) =>
      client.patch(`applications/${application}/enablement/bid/secondary-lender`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries(['useGetBidSecondaryLender', application]);
    },
  });
};
