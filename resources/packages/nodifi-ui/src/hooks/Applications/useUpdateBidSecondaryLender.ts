import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditBidSecondaryLenderFormSchemaType } from '../../schemas';

type UseUpdateBidSecondaryLenderRequest = {
  application?: string;
  data: EditBidSecondaryLenderFormSchemaType;
};

export const useUpdateBidSecondaryLender = () => {
  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidSecondaryLenderRequest) =>
      clientApi.patch(`applications/${application}/enablement/bid/secondary-lender`, data),
  });
};
