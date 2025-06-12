import { clientApi } from '@nodifi/client-api';
import { TypeOfAccountSettingsGroupEnumBrandLogoType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { QueryKeys } from '../../utils';

export const useDeleteGroupLogo = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (type: TypeOfAccountSettingsGroupEnumBrandLogoType) => {
      return clientApi.delete(`/account-settings/group/logo/${type}`);
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: QueryKeys.accountSettings.group.theme }),
  });
};
