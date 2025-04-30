import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetPrimaryBorrower = (application?: string) => {
  return useQuery<App.ApplicationForms.Data.Responses.BusinessData>({
    queryKey: ['applications', application, 'forms', 'commercial-asset', 'primary-borrower'],
    queryFn: () => clientApi.get(`applications/${application}/forms/commercial-asset/primary-borrower`),
  });
};
