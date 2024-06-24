import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useSecurity = (application?: string, security?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.PurchaseData>({
    queryKey: ['getSecurity', application, security],
    queryFn: () => client.get(`securities/${application}/${security}`),
  });
};
