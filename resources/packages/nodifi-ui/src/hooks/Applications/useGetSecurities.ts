import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetSecurities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'enablement', 'securities'],
    queryFn: () =>
      client.get<App.Enablement.Data.Responses.PurchasesIndexData>(`applications/${application}/enablement/securities`),
    enabled: !!application,
  });
};
