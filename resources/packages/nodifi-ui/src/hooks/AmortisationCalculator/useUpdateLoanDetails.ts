import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type UseUpdateLoanDetailsParams = {
  application: string;
  data: AmortisationCalculatorFormSchemaType;
};

export const useUpdateLoanDetails = () => {
  return useMutation({
    mutationKey: ['useUpdateLoanDetails'],
    mutationFn: ({ application, data }: UseUpdateLoanDetailsParams) => {
      return clientApi.post(`/applications/${application}/structured-payments/populate-loan`, data);
    },
  });
};
