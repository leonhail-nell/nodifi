import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { BidDocumentEditorFormSchemaType } from '../../schemas';

type UseUpdateBidDetailsRequest = {
  application?: string;
  data: BidDocumentEditorFormSchemaType;
};

export const useUpdateBidDetails = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: UseUpdateBidDetailsRequest) =>
      client.patch(`applications/${application}/enablement/bid`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries(['applications', application]);
    },
  });
};
