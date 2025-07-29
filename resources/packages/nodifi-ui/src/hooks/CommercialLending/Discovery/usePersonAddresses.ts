import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

export const usePersonAddresses = (application?: string, person?: string) => {
  return useQuery<App.ApplicationForms.People.Data.Responses.PersonOccupancyHistoryData>({
    queryKey: QueryKeys.applications.forms.people.addressesIndex(application ?? '', person ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/${person}/addresses`),
    enabled: !!application && !!person,
  });
};
