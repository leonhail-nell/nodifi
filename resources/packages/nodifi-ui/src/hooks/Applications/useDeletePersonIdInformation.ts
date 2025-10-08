import { clientApi } from '@nodifi/client-api';
import { TypeOfApplicationFormsEnumsIdInformationType } from '@nodifi/types';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeletePersonIdInformationRequest = {
  application: string;
  person: string;
  idType: TypeOfApplicationFormsEnumsIdInformationType;
};

export const useDeletePersonIdInformation = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person, idType }: DeletePersonIdInformationRequest) =>
      clientApi.delete(`applications/${application}/forms/people/${person}/id-information/delete`, {
        idType,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
    },
  });
};
