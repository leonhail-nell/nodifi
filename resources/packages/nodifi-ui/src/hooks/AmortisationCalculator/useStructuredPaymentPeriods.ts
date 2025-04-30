import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export type StructuredPaymentPeriodsRequest = {
  estimatedSettlementDate: Date;
  term: string;
  paymentTerms: string;
};

export const useStructuredPaymentPeriods = (data?: StructuredPaymentPeriodsRequest) => {
  return useQuery({
    queryKey: ['useStructuredPaymentPeriods', data],
    queryFn: () =>
      clientApi.post<App.Calculators.StructuredPayments.Data.Responses.Period[]>(
        `calculators/structured-payment-periods`,
        data
      ),
    enabled: !!data,
  });
};
