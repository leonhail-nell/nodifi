import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { transformBusinessDataResponse } from '../../../utils';

export const useBusiness = (application?: string, business?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'businesses', business],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData> =>
      clientApi.get(`applications/${application}/forms/businesses/${business}`),
    enabled: !!application && !!business,
    select: (data) => transformBusinessDataResponse(data),
  });
};
