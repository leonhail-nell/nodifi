import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useBusinessAssetsAndLiabilities = (application?: string, business?: string | null, enabled?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData>({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'businesses', business],
    queryFn: () => client.get(`applications/${application}/forms/assets-liabilities/businesses/${business}`),
    enabled: !!application && !!business && !!enabled,
  });
};
