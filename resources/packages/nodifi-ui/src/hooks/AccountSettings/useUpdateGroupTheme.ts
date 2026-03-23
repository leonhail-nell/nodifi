import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { GroupSettingsThemeSchemaType } from '../../schemas';

export const useUpdateGroupTheme = () => {
  return useMutation({
    mutationFn: (data: GroupSettingsThemeSchemaType) => {
      return clientApi.post(`/account-settings/group/theme`, data, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
    },
  });
};
