import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useDeleteGroupMemberRequest = {
  group: string;
  member: string;
};

export const useDeleteGroupMember = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ group, member }: useDeleteGroupMemberRequest) =>
      clientApi.delete(`groups/${group}/members/${member}`),
    onSuccess: (_, { group }) => {
      queryClient.invalidateQueries({ queryKey: ['groups', group, 'members'] });
    },
  });
};
