import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

export const useCopyableAddressHistories = (application?: string, person?: string) => {
  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: QueryKeys.applications.forms.people.copyableAddressHistories(application ?? '', person ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/${person}/copyable-address-histories`),
    enabled: !!application && !!person,
  });
};
