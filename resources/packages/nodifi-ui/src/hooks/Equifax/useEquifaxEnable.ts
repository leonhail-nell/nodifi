import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEquifaxEnable = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEquifaxEnable'],
    mutationFn: () => {
      return clientApi.patch<App.Data.FeatureStatusData, null>(`equifax/group/enable`);
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['users', 'current-user'] });
    },
  });
};
