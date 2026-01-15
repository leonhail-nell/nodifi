import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseRemoveRelationshipRequest = {
  organisation: string;
  partId: string;
};

export const useRemoveRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseRemoveRelationshipRequest>({
    mutationFn: ({ organisation, partId }: UseRemoveRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/entity-structure/remove-relationship`, { partId }),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
    },
  });
};
