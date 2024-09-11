import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePersonAssetsAndLiabilities = (application?: string, person?: string | null, enabled?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData>({
    queryKey: ['useAssetsAndLiabilities', application, person],
    queryFn: () => client.get(`applications/${application}/forms/assets-liabilities/people/${person}`),
    enabled: !!application && !!person && !!enabled,
  });
};
