import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetCalculatorApplicants = (application?: string, calculatorType?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.Data.CalculatorApplicantsData>({
    queryKey: ['applications', application, 'calculators', calculatorType],
    queryFn: () => client.get(`applications/${application}/calculators/${calculatorType}`),
    enabled: !!application && !!calculatorType,
  });
};
