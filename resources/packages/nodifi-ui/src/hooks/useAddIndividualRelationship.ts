import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddIndividualRelationshipRequest = {
  organisation: string;
  data: {
    relationshipType: string;
    kind: string;
    individualId: string;
    throughOrganisationId?: string | null;
  };
};

export const useAddIndividualRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddIndividualRelationshipRequest>({
    mutationFn: ({ organisation, data }: UseAddIndividualRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/add-individual`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships'] });
    },
  });
};
