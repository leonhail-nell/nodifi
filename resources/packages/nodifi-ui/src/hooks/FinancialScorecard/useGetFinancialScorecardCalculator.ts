import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { BaseCalculatorInput } from '../../types';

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
