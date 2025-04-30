import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

export const useCopyableAddresses = (application?: string, person?: string) => {
  return useQuery<App.ApplicationForms.People.Data.Responses.OccupancyData[]>({
    queryKey: QueryKeys.applications.forms.people.copyableAddresses(application ?? '', person ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/${person}/copyable-addresses`),
    enabled: !!application && !!person,
  });
};
