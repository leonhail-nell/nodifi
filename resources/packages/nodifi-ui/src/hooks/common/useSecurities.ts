import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useSecurities = (applicationGuid: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.PurchaseData[]>({
    queryKey: ['getSecurities', applicationGuid],
    queryFn: () => client.get(`securities/${applicationGuid}`),
  });
};
