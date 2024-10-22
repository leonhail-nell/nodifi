import { useHttpClientContext } from '@/providers';
import { BaseCalculatorInput } from '@/types';
import { useQuery } from '@tanstack/react-query';

export const useGetFinancialScorecardCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.FinancialScorecards.Data.Scorecard;
      }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
  });
};
