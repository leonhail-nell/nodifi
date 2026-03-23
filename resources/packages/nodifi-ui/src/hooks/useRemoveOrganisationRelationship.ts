import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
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
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseRemoveOrganisationRelationshipRequest>({
    mutationFn: ({ organisation, partId, keyIndividualId }: UseRemoveOrganisationRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/remove-relationship`, { partId, keyIndividualId }),
  });
};
