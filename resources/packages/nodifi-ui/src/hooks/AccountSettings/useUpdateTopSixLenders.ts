import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { TopSixLenderSchemaType } from '../../schemas';

export const useUpdateTopSixLenders = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: TopSixLenderSchemaType) => client.put(`/account-settings/group/`, data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['users', 'current-user'] }),
  });
};
