import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetCalculatorApplicants = (application?: string, calculatorType?: string) => {
  return useQuery<App.Calculators.Data.CalculatorApplicantsData>({
    queryKey: ['applications', application, 'calculators', calculatorType],
    queryFn: () => clientApi.get(`applications/${application}/calculators/${calculatorType}`),
    enabled: !!application && !!calculatorType,
  });
};
