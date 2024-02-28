import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryBorrower = (application?: string, id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.BusinessData>({
    queryKey: ['getPrimaryBorrower', application, id],
    queryFn: () => client.get(`applications/${application}/enquiry/primary-borrower/${id}`),
  });
};
