import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type useEntityStructureRemoveRelationshipRequest = {
  organisation: string;
  partId: string;
};

export const useEntityStructureRemoveRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, useEntityStructureRemoveRelationshipRequest>({
    mutationFn: ({ organisation, partId }: useEntityStructureRemoveRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/entity-structure/remove-relationship`, { partId }),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
    },
  });
};
