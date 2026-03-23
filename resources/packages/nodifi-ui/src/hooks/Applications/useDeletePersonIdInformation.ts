import { clientApi } from '@nodifi/client-api';
import { TypeOfApplicationFormsEnumsIdInformationType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type DeletePersonIdInformationRequest = {
  application: string;
  person: string;
  idType: TypeOfApplicationFormsEnumsIdInformationType;
};

export const useDeletePersonIdInformation = () => {
  return useMutation({
    mutationFn: ({ application, person, idType }: DeletePersonIdInformationRequest) =>
      clientApi.delete(`applications/${application}/forms/people/${person}/id-information/delete`, {
        idType,
      }),
  });
};
