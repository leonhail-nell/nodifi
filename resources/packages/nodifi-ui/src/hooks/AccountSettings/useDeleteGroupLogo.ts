import { clientApi } from '@nodifi/client-api';
import { TypeOfAccountSettingsGroupEnumBrandImageType } from '@nodifi/types';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteGroupLogo = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (type: TypeOfAccountSettingsGroupEnumBrandImageType) => {
      return clientApi.delete(`/account-settings/group/logo/${type}`);
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: queryKeys.accountSettings.group.theme }),
  });
};
