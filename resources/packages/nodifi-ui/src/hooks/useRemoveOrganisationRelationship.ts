import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseRemoveOrganisationRelationshipRequest = {
  organisation: string;
  partId?: string;
  keyIndividualId?: string;
};

export const useRemoveOrganisationRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseRemoveOrganisationRelationshipRequest>({
    mutationFn: ({ organisation, partId, keyIndividualId }: UseRemoveOrganisationRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/remove-relationship`, { partId, keyIndividualId }),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships'] });
    },
  });
};
