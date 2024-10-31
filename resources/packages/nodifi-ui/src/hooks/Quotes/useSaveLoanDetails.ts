import { useHttpClientContext } from '@/providers';
import { TypeOfEnumsLenderSlug } from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type SaveLoanDetailsRequest = {
  application: string;
  applicationQuote: string;
  lender: TypeOfEnumsLenderSlug;
};

export const useSaveLoanDetails = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote, lender }: SaveLoanDetailsRequest) =>
      client.post(`applications/${application}/enablement/quotes/${applicationQuote}/loan-details`, { lender }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
