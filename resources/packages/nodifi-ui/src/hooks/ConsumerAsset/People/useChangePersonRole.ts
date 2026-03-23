import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type ChangePersonRoleRequest = {
  application: string;
  person: string;
  partKind: string;
};

export const useChangePersonRole = () => {
  return useMutation({
    mutationFn: ({ application, person, partKind }: ChangePersonRoleRequest) =>
      clientApi.patch(`applications/${application}/forms/people/${person}/change-role`, {
        partKind,
      }),
  });
};
