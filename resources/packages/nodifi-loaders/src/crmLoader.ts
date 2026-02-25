import { waitForAuthInstance } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import { crmDataFromUser, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';

export interface CrmLoaderData {
  isMyCRM: boolean;
  isNodifiCRM: boolean;
  isCRM: boolean;
  isNewCRM: boolean;
  isImpersonating: boolean;
}

interface CrmLoaderProps {
  queryClient: QueryClient;
}

const DEFAULT_CRM_DATA: CrmLoaderData = {
  isMyCRM: false,
  isNodifiCRM: false,
  isCRM: false,
  isNewCRM: false,
  isImpersonating: false,
};

export const crmLoader = async ({ queryClient }: CrmLoaderProps): Promise<CrmLoaderData> => {
  const authInstance = await waitForAuthInstance();

  if (!authInstance || !authInstance.authenticated) {
    return DEFAULT_CRM_DATA;
  }

  const userData = await queryClient.fetchQuery<{
    user: App.Data.UserData;
    tenant: App.Data.TenantData;
    impersonation: { active: boolean; impersonatorName: string } | null;
  }>({
    queryKey: queryKeys.users.current,
    queryFn: () => clientApi.get('users/current-user'),
  });

  return {
    ...crmDataFromUser(userData?.user),
    isImpersonating: userData?.impersonation?.active ?? false,
  };
};
