import { clientApi } from '@nodifi/client-api';
import { transformBusinessDataResponse } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryEntity = (
  application?: string,
  primaryEntity?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry', 'business', primaryEntity],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData> =>
      clientApi.get(`applications/${application}/forms/enquiry/business/${primaryEntity}`),
    enabled: !!application && !!primaryEntity,
    select: (data) => transformBusinessDataResponse(data),
    ...options,
  });
};
