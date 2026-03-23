import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { BidDocumentEditorFormSchemaType } from '../../schemas';

type UseUpdateBidDetailsRequest = {
  application?: string;
  data: BidDocumentEditorFormSchemaType;
};

export const useUpdateBidDetails = () => {
  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/bid`, data),
  });
};
