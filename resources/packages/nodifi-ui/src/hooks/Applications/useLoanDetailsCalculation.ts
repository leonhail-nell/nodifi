import { useHttpClientContext } from '@/providers';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

interface UseLoanDetailsCalculationParams {
  application?: string;
  data?: EditLoanSpecificDetailsSchemaType;
}

export const useLoanDetailsCalculation = ({ application, data }: UseLoanDetailsCalculationParams) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.CalculatedLoanDetailsData>({
    enabled: !!data && !!application,
    queryKey: ['applications', application, 'enablement', 'loan-details', 'calculate', data],
    queryFn: () => client.post(`applications/${application}/enablement/loan-details/calculate`, data),
  });
};
