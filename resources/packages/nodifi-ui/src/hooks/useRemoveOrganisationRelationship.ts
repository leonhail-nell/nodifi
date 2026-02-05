import { clientApi } from '@nodifi/client-api';
import { CrmEnumsEntityType, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseRemoveOrganisationRelationshipRequest = {
  organisation: string;
  partId?: string;
  keyIndividualId?: string;
  entityId?: string;
  entityType?: TypeOfCrmEnumsEntityType;
};

export const useRemoveOrganisationRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseRemoveOrganisationRelationshipRequest>({
    mutationFn: ({ organisation, partId, keyIndividualId }: UseRemoveOrganisationRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/remove-relationship`, { partId, keyIndividualId }),
    onSuccess: (_, { organisation, entityId, entityType }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'relationships'] });

      if (entityId && entityType) {
        queryClient.invalidateQueries({
          queryKey: [
            entityType === CrmEnumsEntityType.Organisation ? 'organisations' : 'individuals',
            entityId,
            'relationships',
          ],
        });
      }
    },
  });
};
