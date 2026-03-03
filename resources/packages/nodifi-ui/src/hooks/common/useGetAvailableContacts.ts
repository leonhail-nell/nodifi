import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { GetApplicableEntitySchemaType } from '../../schemas';

export const useGetAvailableContacts = (
  application: string,
  data?: GetApplicableEntitySchemaType,
  excludeRootIndividuals: boolean = false,
  enabled: boolean = false
) => {
  return useQuery<App.Data.ApplicableEntityData[]>({
    queryKey: ['applications', application, 'available-contacts', data, excludeRootIndividuals],
    queryFn: () =>
      clientApi.get(`applications/${application}/available-contacts`, {
        ...data,
        excludeRootIndividuals: Number(excludeRootIndividuals),
      }),
    enabled: enabled && !!application,
    placeholderData: keepPreviousData,
  });
};
