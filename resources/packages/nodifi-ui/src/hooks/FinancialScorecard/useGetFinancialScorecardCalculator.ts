import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { BaseCalculatorInput } from '../../types';

export const useGetFinancialScorecardCalculator = (application?: string, calculator?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.FinancialScorecards.Data.Scorecard;
      }
    > => clientApi.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
  });
};
