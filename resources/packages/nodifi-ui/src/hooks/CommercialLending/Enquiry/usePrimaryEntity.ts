import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { transformBusinessDataResponse } from '../../../utils';

export const usePrimaryEntity = (
  application?: string,
  primaryEntity?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry', 'business', primaryEntity],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData> =>
      client.get(`applications/${application}/forms/enquiry/business/${primaryEntity}`),
    enabled: !!application && !!primaryEntity,
    select: (data) => transformBusinessDataResponse(data),
    ...options,
  });
};
