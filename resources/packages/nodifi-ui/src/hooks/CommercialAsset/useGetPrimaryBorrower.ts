import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetPrimaryBorrower = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.BusinessData>({
    queryKey: ['applications', application, 'forms', 'commercial-asset', 'primary-borrower'],
    queryFn: () => client.get(`applications/${application}/forms/commercial-asset/primary-borrower`),
  });
};
