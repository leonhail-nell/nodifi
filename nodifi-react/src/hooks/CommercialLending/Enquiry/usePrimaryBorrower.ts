import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryBorrower = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.BusinessData>({
    queryKey: ['getPrimaryBorrower', application],
    queryFn: () => client.get(`primary-borrower/${application}`),
  });
};
