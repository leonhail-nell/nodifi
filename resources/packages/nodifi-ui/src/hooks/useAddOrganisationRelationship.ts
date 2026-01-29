import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddOrganisationRelationshipRequest = {
  organisation: string;
  data: {
    relationshipType: string;
    kind: string;
    organisationId: string;
    keyIndividualIds?: string[];
  };
};

export const useAddOrganisationRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddOrganisationRelationshipRequest>({
    mutationFn: ({ organisation, data }: UseAddOrganisationRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/add-organisation`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships'] });
    },
  });
};
