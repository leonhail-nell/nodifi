import { clientApi } from '@nodifi/client-api';
import { EnumsCrm } from '@nodifi/types';
import { QueryKeys } from '@nodifi/ui';
import { QueryClient } from '@tanstack/react-query';

export interface CrmLoaderData {
  isMyCRM: boolean;
  isNodifiCRM: boolean;
  isCRM: boolean;
}

interface CrmLoaderProps {
  queryClient: QueryClient;
}

export const crmLoader = async ({ queryClient }: CrmLoaderProps) => {
  const userData = await queryClient.fetchQuery<{
    user: App.Data.UserData;
    tenant: App.Data.TenantData;
  }>({
    queryKey: QueryKeys.users.current,
    queryFn: () => clientApi.get('users/current-user'),
  });

  return {
    isMyCRM: userData?.user?.defaultGroup?.crm === EnumsCrm.MyCRM,
    isNodifiCRM: userData?.user?.defaultGroup?.crm === EnumsCrm.NodifiCRM,
    isCRM:
      userData?.user?.defaultGroup?.crm === EnumsCrm.MyCRM || userData?.user?.defaultGroup?.crm === EnumsCrm.NodifiCRM,
  };
};
