import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { BidSecondaryPreferenceSchemaType } from '../../schemas';

type SaveBidSecondaryPreferenceRequest = {
  application: string;
  applicationQuote: string;
  data: BidSecondaryPreferenceSchemaType & {
    lender: TypeOfEnumsLenderSlug | null;
    otherLenderName?: string;
  };
};

export const useSaveBidSecondaryPreference = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote, data }: SaveBidSecondaryPreferenceRequest) =>
      client.post(`applications/${application}/enablement/quotes/${applicationQuote}/bid-secondary-preference`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
