import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type RemovePersonRequest = {
  application: string;
  person: string;
};

export const useRemovePerson = () => {
  return useMutation({
    mutationFn: ({ application, person }: RemovePersonRequest) =>
      clientApi.patch(`applications/${application}/forms/people/${person}/remove`),
  });
};
