import { clientApi } from '@nodifi/client-api';
import { CrmEnumsEntityType, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseRemoveIndividualRelationshipRequest = {
  individual: string;
  partId?: string;
  keyIndividualId?: string;
  entityId?: string;
  entityType?: TypeOfCrmEnumsEntityType;
};

export const useRemoveIndividualRelationship = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseRemoveIndividualRelationshipRequest>({
    mutationFn: ({ individual, partId, keyIndividualId }: UseRemoveIndividualRelationshipRequest) =>
      clientApi.post(`individuals/${individual}/relationships/remove-relationship`, { partId, keyIndividualId }),
    onSuccess: (_, { individual, entityId, entityType }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'relationships'] });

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
