import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type SaveLoanDetailsRequest = {
  application: string;
  applicationQuote: string;
  lender: TypeOfEnumsLenderSlug | null;
  otherLenderName?: string;
};

export const useSaveLoanDetails = () => {
  return useMutation({
    mutationFn: ({ application, applicationQuote, lender, otherLenderName = '' }: SaveLoanDetailsRequest) =>
      clientApi.post(`applications/${application}/enablement/quotes/${applicationQuote}/loan-details`, {
        lender,
        otherLenderName,
      }),
  });
};
