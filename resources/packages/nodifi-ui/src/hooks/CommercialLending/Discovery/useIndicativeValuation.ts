import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

type IndicativeValuationRequest = {
  application?: string;
  calculator?: string;
  data?: { year: string; ebitdaMultiplier: string }[];
};

export const useIndicativeValuation = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application, calculator, data }: IndicativeValuationRequest) =>
      client.post<App.Calculators.Data.FinancialAnalysis.BusinessValueData, unknown>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis/indicative-valuation`,
        { periods: data }
      ),
  });
};
