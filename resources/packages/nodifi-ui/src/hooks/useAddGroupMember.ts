import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddBusinessParams = {
  group?: string;
  data: {
    individualIds?: string[];
  };
};

export const useAddGroupMember = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ group, data }: AddBusinessParams) => clientApi.post(`groups/${group}/members`, data),
    onSuccess: (_, { group }) => {
      queryClient.invalidateQueries({ queryKey: ['groups', group, 'members'] });
    },
  });
};
