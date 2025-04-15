import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { QueryKeys } from '../../../utils';

export const useCopyableAddressHistories = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: QueryKeys.applications.forms.people.copyableAddressHistories(application ?? '', person ?? ''),
    queryFn: () => client.get(`applications/${application}/forms/people/${person}/copyable-address-histories`),
    enabled: !!application && !!person,
  });
};
