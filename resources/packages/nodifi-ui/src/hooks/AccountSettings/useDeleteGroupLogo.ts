import { clientApi } from '@nodifi/client-api';
import { TypeOfAccountSettingsGroupEnumBrandImageType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

export const useDeleteGroupLogo = () => {
  return useMutation({
    mutationFn: (type: TypeOfAccountSettingsGroupEnumBrandImageType) => {
      return clientApi.delete(`/account-settings/group/logo/${type}`);
    },
  });
};
