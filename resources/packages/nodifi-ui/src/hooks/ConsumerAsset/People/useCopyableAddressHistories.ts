import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useCopyableAddressHistories = (application?: string, person?: string) => {
  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: queryKeys.applications.forms.people.copyableAddressHistories(application ?? '', person ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/${person}/copyable-address-histories`),
    enabled: !!application && !!person,
  });
};
