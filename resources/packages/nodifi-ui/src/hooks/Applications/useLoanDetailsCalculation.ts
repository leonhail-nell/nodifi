import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';

interface UseLoanDetailsCalculationParams {
  application?: string;
  data?: EditLoanSpecificDetailsSchemaType;
}

export const useLoanDetailsCalculation = ({ application, data }: UseLoanDetailsCalculationParams) => {
  return useQuery<App.Enablement.Data.Responses.CalculatedLoanDetailsData>({
    enabled: !!data && !!application,
    keepPreviousData: true,
    queryKey: ['applications', application, 'enablement', 'loan-details', 'calculate', data],
    queryFn: () => clientApi.post(`applications/${application}/enablement/loan-details/calculate`, data),
  });
};
