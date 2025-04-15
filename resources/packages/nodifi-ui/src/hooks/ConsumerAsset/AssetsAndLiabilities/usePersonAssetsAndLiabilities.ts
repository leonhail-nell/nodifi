import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const usePersonAssetsAndLiabilities = (application?: string, person?: string | null, enabled?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData>({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'people', person],
    queryFn: () => client.get(`applications/${application}/forms/assets-liabilities/people/${person}`),
    enabled: !!application && !!person && !!enabled,
  });
};
