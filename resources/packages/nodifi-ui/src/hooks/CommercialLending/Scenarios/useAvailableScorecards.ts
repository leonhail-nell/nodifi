import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useAvailableScorecards = (application?: string) => {
  return useQuery({
    queryKey: queryKeys.applications.forms.calculators.availableScorecards(application || ''),
    queryFn: (): Promise<App.Calculators.FinancialScorecards.Data.Responses.ScorecardData[]> =>
      clientApi.get(`applications/${application}/forms/calculators/available-scorecards`),
    enabled: !!application,
  });
};
