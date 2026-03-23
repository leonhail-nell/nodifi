import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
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
  return useMutation({
    mutationFn: ({ application, applicationQuote, data }: SaveBidSecondaryPreferenceRequest) =>
      clientApi.post(
        `applications/${application}/enablement/quotes/${applicationQuote}/bid-secondary-preference`,
        data
      ),
  });
};
