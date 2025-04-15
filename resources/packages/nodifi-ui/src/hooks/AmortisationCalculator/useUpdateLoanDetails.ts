import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type UseUpdateLoanDetailsParams = {
  application: string;
  data: AmortisationCalculatorFormSchemaType;
};

export const useUpdateLoanDetails = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useUpdateLoanDetails'],
    mutationFn: ({ application, data }: UseUpdateLoanDetailsParams) => {
      return client.post(`/applications/${application}/structured-payments/populate-loan`, data);
    },
  });
};
