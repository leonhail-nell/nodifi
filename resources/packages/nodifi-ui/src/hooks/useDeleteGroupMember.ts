import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useDeleteGroupMemberRequest = {
  group: string;
  member: string;
};

export const useDeleteGroupMember = () => {
  return useMutation({
    mutationFn: ({ group, member }: useDeleteGroupMemberRequest) =>
      clientApi.delete(`groups/${group}/members/${member}`),
  });
};
