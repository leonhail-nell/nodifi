import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { GroupSettingsThemeSchemaType } from '../../schemas';

export const useUpdateGroupTheme = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: GroupSettingsThemeSchemaType) => {
      return clientApi.post(`/account-settings/group/theme`, data, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: queryKeys.accountSettings.group.theme }),
  });
};
