import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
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
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseRemoveIndividualRelationshipRequest>({
    mutationFn: ({ individual, partId, keyIndividualId }: UseRemoveIndividualRelationshipRequest) =>
      clientApi.post(`individuals/${individual}/relationships/remove-relationship`, { partId, keyIndividualId }),
  });
};
