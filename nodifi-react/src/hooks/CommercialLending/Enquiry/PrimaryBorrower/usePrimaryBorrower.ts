import { useHttpClientContext } from '@/providers';
import { transformBusinessDataResponse } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryBorrower = (application?: string, primaryBorrower?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['getPrimaryBorrower', application, primaryBorrower],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData> =>
      client.get(`applications/${application}/forms/enquiry/business/${primaryBorrower}`),
    enabled: !!application,
    select: (data) => transformBusinessDataResponse(data),
  });
};
