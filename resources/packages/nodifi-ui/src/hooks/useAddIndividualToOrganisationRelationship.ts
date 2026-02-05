import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddIndividualToOrganisationRelationshipRequest = {
  organisation: string;
  data: {
    relationshipType: string;
    kind: string;
    individualId: string;
    throughOrganisationId?: string | null;
  };
};

export const useAddIndividualToOrganisationRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddIndividualToOrganisationRelationshipRequest>({
    mutationFn: ({ organisation, data }: UseAddIndividualToOrganisationRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/add-individual`, data),
    onSuccess: (_, { organisation, data }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships'] });
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships', 'applicable'] });
      queryClient.invalidateQueries({ queryKey: ['individuals', data.individualId, 'relationships'] });
    },
  });
};
