import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { GetApplicableEntitySchemaType } from '../schemas/GetApplicableEntity.schema';
import { Paginator } from '../types';

export const useGetApplicableIndividuals = (
  organisation: string,
  data?: GetApplicableEntitySchemaType,
  enabled: boolean = false
) => {
  return useQuery<Paginator<App.Crm.Organisations.Data.Responses.ApplicableEntityData>>({
    queryKey: ['organisations', organisation, 'entity-structure', 'applicable-individuals', data],
    queryFn: () => clientApi.get(`organisations/${organisation}/entity-structure/applicable-individuals`, data),
    enabled: !!organisation && enabled,
    placeholderData: keepPreviousData,
  });
};
