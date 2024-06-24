import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type ChangePersonRoleRequest = {
  application: string;
  person: string;
  partKind: string;
};

export const useChangePersonRole = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person, partKind }: ChangePersonRoleRequest) =>
      client.patch(`applications/${application}/forms/people/${person}/change-role`, {
        partKind,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useApplicants'] });
      queryClient.invalidateQueries({ queryKey: ['usePerson'] });
    },
  });
};
