import { useHttpClientContext } from '@/providers';
import { QueryKeys } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useCopyableAddresses = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.People.Data.Responses.OccupancyData[]>({
    queryKey: QueryKeys.applications.forms.people.copyableAddresses(application ?? '', person ?? ''),
    queryFn: () => client.get(`applications/${application}/forms/people/${person}/copyable-addresses`),
    enabled: !!application && !!person,
  });
};
