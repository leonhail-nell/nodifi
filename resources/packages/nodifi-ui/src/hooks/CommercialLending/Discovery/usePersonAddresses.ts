import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { QueryKeys } from '../../../utils';

export const usePersonAddresses = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.People.Data.Responses.OccupancyData[]>({
    queryKey: QueryKeys.applications.forms.people.addressesIndex(application ?? '', person ?? ''),
    queryFn: () => client.get(`applications/${application}/forms/people/${person}/addresses`),
    enabled: !!application && !!person,
  });
};
