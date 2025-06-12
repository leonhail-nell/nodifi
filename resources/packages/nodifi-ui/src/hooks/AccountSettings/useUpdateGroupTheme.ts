import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { GroupSettingsThemeSchemaType } from '../../schemas';
import { QueryKeys } from '../../utils';

export const useUpdateGroupTheme = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: GroupSettingsThemeSchemaType) => {
      return clientApi.post(`/account-settings/group/theme`, data, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: QueryKeys.accountSettings.group.theme }),
  });
};
