import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetSecurities = (application?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'enablement', 'securities'],
    queryFn: () =>
      clientApi.get<App.Enablement.Data.Responses.PurchasesIndexData>(
        `applications/${application}/enablement/securities`
      ),
    enabled: !!application,
  });
};
