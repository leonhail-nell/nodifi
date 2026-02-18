import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { GetApplicableEntitySchemaType } from '../../../schemas/GetApplicableEntity.schema';
import { usePaginatedInfiniteScroll } from '../../usePaginatedInfiniteScroll';

export const useGetApplicableApplicationFormOrganisationsInfinite = (
  application: string,
  business: string,
  data?: GetApplicableEntitySchemaType,
  enabled: boolean = false,
  perPage: number = 100
) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableEntityData>({
    queryKey: [
      'applications',
      application,
      'forms',
      'businesses',
      business,
      'applicable-organisations-infinite',
      data,
      perPage,
    ],
    queryFn: ({ pageParam }) =>
      clientApi.get(`applications/${application}/forms/businesses/${business}/applicable-organisations`, {
        ...data,
        page: pageParam,
        per_page: perPage,
      }),
    initialPageParam: 1,
    enabled: !!application && !!business && enabled,
    placeholderData: keepPreviousData,
  });
};
