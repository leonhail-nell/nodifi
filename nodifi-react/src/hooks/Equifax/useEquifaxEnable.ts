import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEquifaxEnable = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEquifaxEnable'],
    mutationFn: (id: string) => {
      return client.patch<App.Data.Groups.GroupData, null>(`equifax/group/${id}/enable`);
    },
    onSuccess: (data) => {
      queryClient.setQueryData(['useEquifaxCheck'], data);
    },
  });
};
