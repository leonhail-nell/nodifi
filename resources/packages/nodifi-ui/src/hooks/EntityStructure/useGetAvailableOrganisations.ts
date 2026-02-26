import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { GetApplicableEntitySchemaType } from '../../schemas';

export const useGetAvailableOrganisations = (
  application: string,
  data?: GetApplicableEntitySchemaType,
  enabled: boolean = false
) => {
  return useQuery<App.Data.ApplicableEntityData[]>({
    queryKey: ['applications', application, 'available-organisations', data],
    queryFn: () =>
      clientApi.get(`applications/${application}/available-organisations`, {
        ...data,
      }),
    enabled: enabled && !!application,
    placeholderData: keepPreviousData,
  });
};
