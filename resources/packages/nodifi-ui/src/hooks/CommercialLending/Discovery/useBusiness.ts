import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { transformBusinessDataResponse } from '../../../utils';

export const useBusiness = (application?: string, business?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'businesses', business],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData> =>
      client.get(`applications/${application}/forms/businesses/${business}`),
    enabled: !!application && !!business,
    select: (data) => transformBusinessDataResponse(data),
  });
};
