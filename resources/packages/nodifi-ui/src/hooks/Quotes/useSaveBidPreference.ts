import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { BidPreferenceSchemaType } from '../../schemas';

type SaveBidPreferenceRequest = {
  application: string;
  applicationQuote: string;
  data: BidPreferenceSchemaType & {
    lender: TypeOfEnumsLenderSlug | null;
    otherLenderName?: string;
  };
};

export const useSaveBidPreference = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote, data }: SaveBidPreferenceRequest) =>
      client.post(`applications/${application}/enablement/quotes/${applicationQuote}/bid-preference`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
