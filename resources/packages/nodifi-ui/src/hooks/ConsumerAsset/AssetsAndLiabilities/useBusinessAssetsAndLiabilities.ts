import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useBusinessAssetsAndLiabilities = (application?: string, business?: string | null, enabled?: boolean) => {
  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData>({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'businesses', business],
    queryFn: () => clientApi.get(`applications/${application}/forms/assets-liabilities/businesses/${business}`),
    enabled: !!application && !!business && !!enabled,
  });
};
