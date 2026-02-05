import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddOrganisationToIndividualRelationshipRequest = {
  individual: string;
  data: {
    relationshipType: string;
    kind: string;
    organisationId: string;
    keyIndividualIds?: string[];
  };
};

export const useAddOrganisationToIndividualRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddOrganisationToIndividualRelationshipRequest>({
    mutationFn: ({ individual, data }: UseAddOrganisationToIndividualRelationshipRequest) =>
      clientApi.post(`individuals/${individual}/relationships/add-organisation`, data),
    onSuccess: (_, { individual, data }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'relationships'] });
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'relationships', 'applicable'] });
      queryClient.invalidateQueries({ queryKey: ['organisations', data.organisationId, 'relationships'] });
    },
  });
};
