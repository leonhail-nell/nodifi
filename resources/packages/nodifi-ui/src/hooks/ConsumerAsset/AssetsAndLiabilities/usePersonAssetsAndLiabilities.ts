import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePersonAssetsAndLiabilities = (application?: string, person?: string | null, enabled?: boolean) => {
  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData>({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'people', person],
    queryFn: () => clientApi.get(`applications/${application}/forms/assets-liabilities/people/${person}`),
    enabled: !!application && !!person && !!enabled,
  });
};
