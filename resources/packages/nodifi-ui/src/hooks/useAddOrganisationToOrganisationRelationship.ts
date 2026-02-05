import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddOrganisationToOrganisationRelationshipRequest = {
  organisation: string;
  data: {
    relationshipType: string;
    kind: string;
    organisationId: string;
    keyIndividualIds?: string[];
  };
};

export const useAddOrganisationToOrganisationRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddOrganisationToOrganisationRelationshipRequest>(
    {
      mutationFn: ({ organisation, data }: UseAddOrganisationToOrganisationRelationshipRequest) =>
        clientApi.post(`organisations/${organisation}/relationships/add-organisation`, data),
      onSuccess: (_, { organisation, data }) => {
        queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
        queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships'] });
        queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships', 'applicable'] });
        queryClient.invalidateQueries({ queryKey: ['organisations', data.organisationId, 'relationships'] });
      },
    }
  );
};
