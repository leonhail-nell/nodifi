import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useCopyableAddresses = (application?: string, person?: string) => {
  return useQuery<App.ApplicationForms.People.Data.Responses.OccupancyData[]>({
    queryKey: queryKeys.applications.forms.people.copyableAddresses(application ?? '', person ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/${person}/copyable-addresses`),
    enabled: !!application && !!person,
  });
};
