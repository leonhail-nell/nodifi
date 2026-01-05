import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditBidSecondaryLenderFormSchemaType } from '../../schemas';

type UseUpdateBidSecondaryLenderRequest = {
  application?: string;
  data: EditBidSecondaryLenderFormSchemaType;
};

export const useUpdateBidSecondaryLender = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidSecondaryLenderRequest) =>
      clientApi.patch(`applications/${application}/enablement/bid/secondary-lender`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
