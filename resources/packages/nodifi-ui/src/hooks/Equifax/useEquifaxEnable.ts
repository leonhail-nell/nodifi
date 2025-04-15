import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useEquifaxEnable = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEquifaxEnable'],
    mutationFn: () => {
      return client.patch<App.Data.FeatureStatusData, null>(`equifax/group/enable`);
    },
    onSuccess: (data) => {
      queryClient.setQueryData(['equifax', 'group', 'check'], data);
    },
  });
};
