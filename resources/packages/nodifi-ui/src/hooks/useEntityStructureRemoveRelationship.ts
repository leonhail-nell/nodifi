import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type useEntityStructureRemoveRelationshipRequest = {
  organisation: string;
  partId: string;
};

export const useEntityStructureRemoveRelationship = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, useEntityStructureRemoveRelationshipRequest>({
    mutationFn: ({ organisation, partId }: useEntityStructureRemoveRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/entity-structure/remove-relationship`, { partId }),
  });
};
