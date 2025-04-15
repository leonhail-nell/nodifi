import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EditBidSecondaryLenderFormSchemaType } from '../../schemas';

type UseUpdateBidSecondaryLenderRequest = {
  application?: string;
  data: EditBidSecondaryLenderFormSchemaType;
};

export const useUpdateBidSecondaryLender = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidSecondaryLenderRequest) =>
      client.patch(`applications/${application}/enablement/bid/secondary-lender`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries(['applications', application]);
    },
  });
};
