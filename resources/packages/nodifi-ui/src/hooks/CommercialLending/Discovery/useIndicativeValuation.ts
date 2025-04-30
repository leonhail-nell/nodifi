import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type IndicativeValuationRequest = {
  application?: string;
  calculator?: string;
  data?: { year: string; ebitdaMultiplier: string }[];
};

export const useIndicativeValuation = () => {
  return useMutation({
    mutationFn: ({ application, calculator, data }: IndicativeValuationRequest) =>
      clientApi.post<App.Calculators.Data.FinancialAnalysis.BusinessValueData, unknown>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis/indicative-valuation`,
        { periods: data }
      ),
  });
};
