import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type ImportFinancialScorecardRequest = {
  application: string;
  file: File;
};

export const useImportFinancialScorecard = () => {
  return useMutation({
    mutationFn: ({ application, file }: ImportFinancialScorecardRequest) =>
      clientApi.post<App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardResponseData>(
        `applications/${application}/forms/discovery/import-financial-scorecard`,
        { file },
        { headers: { 'Content-Type': 'multipart/form-data' } }
      ),
  });
};
