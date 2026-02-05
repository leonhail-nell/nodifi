import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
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
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddIndividualToIndividualRelationshipRequest>({
    mutationFn: ({ individual, data }: UseAddIndividualToIndividualRelationshipRequest) =>
      clientApi.post(`individuals/${individual}/relationships/add-individual`, data),
    onSuccess: (_, { individual, data }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'relationships'] });
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'relationships', 'applicable'] });
      queryClient.invalidateQueries({ queryKey: ['individuals', data.individualId, 'relationships'] });
    },
  });
};
