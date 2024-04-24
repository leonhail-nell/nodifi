import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

type IndicativeValuationRequest = {
  application?: string;
  calculator?: string;
  data?: { year: string; ebitdaoMultiplier: string }[];
};

export const useIndicativeValuation = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application, calculator, data }: IndicativeValuationRequest) =>
      client.post<App.Calculators.FinancialScorecard.Data.BusinessValuationData[], unknown>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis/indicative-valuation`,
        { periods: data }
      ),
  });
};
