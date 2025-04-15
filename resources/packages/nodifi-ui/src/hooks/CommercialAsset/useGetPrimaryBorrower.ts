import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetPrimaryBorrower = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.BusinessData>({
    queryKey: ['applications', application, 'forms', 'commercial-asset', 'primary-borrower'],
    queryFn: () => client.get(`applications/${application}/forms/commercial-asset/primary-borrower`),
  });
};
