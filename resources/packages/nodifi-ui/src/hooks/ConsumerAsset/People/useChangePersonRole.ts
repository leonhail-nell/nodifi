import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type ChangePersonRoleRequest = {
  application: string;
  person: string;
  partKind: string;
};

export const useChangePersonRole = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person, partKind }: ChangePersonRoleRequest) =>
      clientApi.patch(`applications/${application}/forms/people/${person}/change-role`, {
        partKind,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
    },
  });
};
