import { useHttpClientContext } from '@/providers';
import { QueryKeys } from '@/utils';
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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.people.all(application) });
    },
  });
};
