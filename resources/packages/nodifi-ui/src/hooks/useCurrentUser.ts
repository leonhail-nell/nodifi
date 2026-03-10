import { clientApi } from '@nodifi/client-api';
import { EnumsCrm } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useMemo } from 'react';

export interface ImpersonationState {
  active: boolean;
  impersonatorName: string;
}

export interface CurrentUserResponse {
  user: App.Data.UserData;
  tenant: App.Data.TenantData;
  impersonation: ImpersonationState | null;
}

export const useCurrentUser = (enabled = true) => {
  const currentUser = useQuery<CurrentUserResponse>({
    queryKey: ['users', 'current-user'],
    queryFn: () => clientApi.get('users/current-user'),
    enabled: enabled,
  });

  const isNewCrm = useMemo(() => {
    return currentUser.data?.user?.defaultGroup?.crm === EnumsCrm.NewCRM;
  }, [currentUser.data?.user?.defaultGroup?.crm]);

  const isMyCRM = useMemo(() => {
    return currentUser.data?.user?.defaultGroup?.crm === EnumsCrm.MyCRM;
  }, [currentUser.data?.user?.defaultGroup?.crm]);

  const isNodifiCRM = useMemo(() => {
    return currentUser.data?.user?.defaultGroup?.crm === EnumsCrm.NodifiCRM;
  }, [currentUser.data?.user?.defaultGroup?.crm]);

  const isCRM = useMemo(() => {
    return !!isNodifiCRM || !!isMyCRM;
  }, [isNodifiCRM, isMyCRM]);

  const isStandalone = useMemo(() => {
    return currentUser.data?.user?.defaultGroup?.isStandalone;
  }, [currentUser.data?.user?.defaultGroup?.isStandalone]);

  const impersonation = currentUser.data?.impersonation ?? null;

  return { ...currentUser, isMyCRM, isNodifiCRM, isCRM, isNewCrm, impersonation, isStandalone };
};
