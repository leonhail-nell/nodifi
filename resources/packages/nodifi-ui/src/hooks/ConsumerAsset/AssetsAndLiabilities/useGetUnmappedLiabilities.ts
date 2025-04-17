import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useGetUnmappedLiabilities = (application?: string, kind?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'liabilities', 'unmapped', kind],
    queryFn: () =>
      client.get<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[]>(
        `applications/${application}/forms/assets-liabilities/liabilities/unmapped?assetKind=${kind}`
      ),
    enabled: !!application && !!kind,
  });
};
