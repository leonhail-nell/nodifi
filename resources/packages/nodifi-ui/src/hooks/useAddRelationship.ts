import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddRelationshipRequest = {
  organisation: string;
  data: {
    organisationId?: string;
    individualId?: string;
    parentId: string;
    kind: string;
  };
};

export const useAddRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddRelationshipRequest>({
    mutationFn: ({ organisation, data }: UseAddRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/entity-structure/add-relationship`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'entity-structure'] });
    },
  });
};
