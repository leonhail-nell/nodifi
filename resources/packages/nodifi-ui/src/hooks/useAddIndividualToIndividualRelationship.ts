import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddIndividualToIndividualRelationshipRequest = {
  individual: string;
  data: {
    relationshipType: string;
    kind: string;
    individualId: string;
  };
};

export const useAddIndividualToIndividualRelationship = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddIndividualToIndividualRelationshipRequest>({
    mutationFn: ({ individual, data }: UseAddIndividualToIndividualRelationshipRequest) =>
      clientApi.post(`individuals/${individual}/relationships/add-individual`, data),
  });
};
