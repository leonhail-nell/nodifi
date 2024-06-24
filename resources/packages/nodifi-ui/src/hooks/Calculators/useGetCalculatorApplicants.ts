import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetCalculatorApplicants = (application?: string, calculatorType?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.Data.CalculatorApplicantsData>({
    queryKey: ['getCalculatorApplicants', application, calculatorType],
    queryFn: () => client.get(`applications/${application}/calculators/${calculatorType}`),
    enabled: !!application && !!calculatorType,
  });
};
