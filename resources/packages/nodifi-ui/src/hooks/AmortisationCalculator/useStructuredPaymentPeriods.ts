import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export type StructuredPaymentPeriodsRequest = {
  estimatedSettlementDate: Date;
  term: string;
  paymentTerms: string;
};

export const useStructuredPaymentPeriods = (data?: StructuredPaymentPeriodsRequest) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useStructuredPaymentPeriods', data],
    queryFn: () =>
      client.post<App.Calculators.StructuredPayments.Data.Responses.Period[]>(
        `calculators/structured-payment-periods`,
        data
      ),
    enabled: !!data,
  });
};
