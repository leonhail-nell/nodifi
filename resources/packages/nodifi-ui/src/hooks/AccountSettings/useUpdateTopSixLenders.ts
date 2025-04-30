import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { TopSixLenderSchemaType } from '../../schemas';

export const useUpdateTopSixLenders = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: TopSixLenderSchemaType) => clientApi.put(`/account-settings/group/`, data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['users', 'current-user'] }),
  });
};
