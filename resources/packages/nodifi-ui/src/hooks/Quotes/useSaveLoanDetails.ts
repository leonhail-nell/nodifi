import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

type SaveLoanDetailsRequest = {
  application: string;
  applicationQuote: string;
  lender: TypeOfEnumsLenderSlug | null;
  otherLenderName?: string;
};

export const useSaveLoanDetails = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote, lender, otherLenderName = '' }: SaveLoanDetailsRequest) =>
      client.post(`applications/${application}/enablement/quotes/${applicationQuote}/loan-details`, {
        lender,
        otherLenderName,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
