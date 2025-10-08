import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const usePersonAddresses = (application?: string, person?: string) => {
  return useQuery<App.ApplicationForms.People.Data.Responses.PersonOccupancyHistoryData>({
    queryKey: queryKeys.applications.forms.people.addressesIndex(application ?? '', person ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/${person}/addresses`),
    enabled: !!application && !!person,
  });
};
