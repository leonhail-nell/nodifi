import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetUnmappedLiabilities = (application?: string, kind?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'liabilities', 'unmapped', kind],
    queryFn: () =>
      clientApi.get<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[]>(
        `applications/${application}/forms/assets-liabilities/liabilities/unmapped?assetKind=${kind}`
      ),
    enabled: !!application && !!kind,
  });
};
