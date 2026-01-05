import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { BidDocumentEditorFormSchemaType } from '../../schemas';

type UseUpdateBidDetailsRequest = {
  application?: string;
  data: BidDocumentEditorFormSchemaType;
};

export const useUpdateBidDetails = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/bid`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
