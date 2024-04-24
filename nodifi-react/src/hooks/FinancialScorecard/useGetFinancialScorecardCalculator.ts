import { useHttpClientContext } from '@/providers';
import { BaseCalculatorInput } from '@/types';
import { useQuery } from '@tanstack/react-query';

export const useGetFinancialScorecardCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['getCalculators', application, calculator],
    queryFn: (): Promise<
      App.Calculators.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.FinancialScorecard.Data.Scorecard;
      }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
  });
};
