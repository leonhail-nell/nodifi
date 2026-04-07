import { clientApi } from '@nodifi/client-api';
import { TypeOfAiEnumsFinancialAnalysisSection } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type GenerateFinancialAnalysisCommentaryRequest = {
  application?: string;
  calculator?: string;
  section: TypeOfAiEnumsFinancialAnalysisSection;
};

export const useGenerateFinancialAnalysisCommentary = () => {
  return useMutation({
    mutationFn: ({ application, calculator, section }: GenerateFinancialAnalysisCommentaryRequest) =>
      clientApi.post<App.Calculators.FinancialScorecards.Data.Responses.AnalysisCommentaryData, unknown>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis/${section}/generate-commentary`
      ),
  });
};
