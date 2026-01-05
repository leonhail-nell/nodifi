import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';

interface UseLoanDetailsCalculationParams {
  application?: string;
  data?: EditLoanSpecificDetailsSchemaType;
}

export const useLoanDetailsCalculation = ({ application, data }: UseLoanDetailsCalculationParams) => {
  return useQuery<App.Enablement.Data.Responses.CalculatedLoanDetailsData>({
    enabled: !!data && !!application,
    placeholderData: keepPreviousData,
    queryKey: ['applications', application, 'enablement', 'loan-details', 'calculate', data],
    queryFn: () => clientApi.post(`applications/${application}/enablement/loan-details/calculate`, data),
  });
};
